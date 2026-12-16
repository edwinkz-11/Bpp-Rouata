<?php

namespace App\Services;

use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Mengambil DAFTAR berita (judul, tanggal, tautan) dari situs resmi Kementerian Pertanian.
 * Hanya judul + tautan yang ditampilkan; isi berita dibaca di pertanian.go.id (sumber).
 * Hasil di-cache. Jika situs sumber gagal diakses, tampil cache terakhir atau tombol ke situs Kementan.
 */
class KementanNewsService
{
    private const MONTHS = [
        'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4, 'mei' => 5, 'juni' => 6,
        'juli' => 7, 'agustus' => 8, 'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
    ];

    public function enabled(): bool
    {
        return (bool) config('kementan.news_enabled');
    }

    /** @return array<int, array{id:int,title:string,url:string,image:string,date:?Carbon}> */
    public function latest(int $limit = 6): array
    {
        if (! $this->enabled()) {
            return [];
        }

        $items = Cache::get('kementan_news');

        if ($items === null) {
            $fresh = $this->withDates($this->fetch());

            if ($fresh) {
                Cache::forever('kementan_news_last', $fresh);
            }

            $items = $fresh ?: Cache::get('kementan_news_last', []);

            // Saat sumber gagal, coba lagi setelah 10 menit saja. Tanpa jeda ini setiap
            // pengunjung ikut menunggu timeout situs sumber.
            $minutes = $fresh ? config('kementan.cache_minutes') : 10;
            Cache::put('kementan_news', $items, now()->addMinutes($minutes));
        }

        return array_slice($items, 0, $limit);
    }

    private function fetch(): array
    {
        foreach (config('kementan.news_sources') as $url) {
            try {
                $res = Http::timeout(config('kementan.timeout'))
                    ->withUserAgent('Mozilla/5.0 (compatible; BPP-Routa-Website/1.0)')
                    ->retry(1, 300, throw: false)
                    ->get($url);

                if ($res->successful()) {
                    $items = $this->parse($res->body());
                    if (count($items) >= 3) {
                        return $items;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Berita Kementan gagal diambil: '.$e->getMessage(), ['url' => $url]);
            }
        }

        return [];
    }

    /**
     * Halaman daftar berita tidak memuat tanggal terbit. Tanggal diambil dari halaman
     * detail masing-masing berita (paralel), lalu disimpan per id agar cukup diambil sekali.
     */
    private function withDates(array $items): array
    {
        $missing = [];

        foreach ($items as $i => $item) {
            if ($item['date']) {
                continue;
            }

            if ($cached = Cache::get('kementan_news_date_'.$item['id'])) {
                $items[$i]['date'] = Carbon::parse($cached);
            } else {
                $missing[$i] = $item;
            }
        }

        $missing = array_slice($missing, 0, 10, true);

        if (! $missing) {
            return $items;
        }

        try {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (array $item) => $pool->as((string) $item['id'])
                    ->timeout(config('kementan.timeout'))
                    ->withUserAgent('Mozilla/5.0 (compatible; BPP-Routa-Website/1.0)')
                    ->get($item['url']),
                array_values($missing)
            ));
        } catch (\Throwable $e) {
            Log::warning('Tanggal berita Kementan gagal diambil: '.$e->getMessage());

            return $items;
        }

        foreach ($missing as $i => $item) {
            $res = $responses[(string) $item['id']] ?? null;

            if (! $res instanceof Response || ! $res->successful()) {
                continue;
            }

            if ($date = $this->parsePublishedDate($res->body())) {
                $items[$i]['date'] = $date;
                Cache::put('kementan_news_date_'.$item['id'], $date->toDateString(), now()->addDays(60));
            }
        }

        return $items;
    }

    /** Waktu terbit di halaman detail ditulis "2026-12-14 15:38:28". */
    public function parsePublishedDate(string $html): ?Carbon
    {
        $text = strip_tags($html);

        if (! preg_match('/(?<!\d)(20\d{2})-(\d{2})-(\d{2})\s+\d{2}:\d{2}:\d{2}(?!\d)/', $text, $m)
            || ! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return null;
        }

        return Carbon::create((int) $m[1], (int) $m[2], (int) $m[3]);
    }

    public function parse(string $html): array
    {
        $prev = libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $xp = new DOMXPath($dom);
        $links = $xp->query('//a[contains(@href,"/news/view/")]');
        $items = [];

        foreach ($links as $a) {
            /** @var DOMElement $a */
            if (! preg_match('#/news/view/(\d+)#', $a->getAttribute('href'), $m)) {
                continue;
            }

            $id = (int) $m[1];
            $title = $this->clean($a->textContent);
            $title = trim(preg_replace('/^gambar\s*/iu', '', $title));
            // Buang tanggal yang ikut terbawa di awal/akhir teks tautan.
            $date = $this->findDate($title);
            $title = trim(preg_replace($this->dateRegex(), '', $title));

            if (mb_strlen($title) < 15) {
                continue;
            }

            if (! isset($items[$id]) || mb_strlen($title) > mb_strlen($items[$id]['title'])) {
                $items[$id] = [
                    'id' => $id,
                    'title' => $title,
                    'url' => rtrim(config('kementan.base_url'), '/').'/index.php/news/view/'.$id,
                    'image' => rtrim(config('kementan.base_url'), '/').'/img/news/img_big/'.$id,
                    'date' => $date ?? ($items[$id]['date'] ?? null),
                ];
            }
        }

        krsort($items); // id lebih besar = lebih baru

        return array_values($items);
    }

    private function dateRegex(): string
    {
        return '/(?<!\d)\d{1,2}\s*(?:januari|februari|maret|april|mei|juni|juli|agustus|september|oktober|november|desember)\s+\d{4}(?!\d)|(?<!\d)\d{1,2}-\d{1,2}-\d{4}(?!\d)/iu';
    }

    private function findDate(string $text): ?Carbon
    {
        if (! preg_match($this->dateRegex(), $text, $m)) {
            return null;
        }

        try {
            if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $m[0], $p)) {
                return Carbon::create((int) $p[3], (int) $p[2], (int) $p[1]);
            }
            preg_match('/(\d{1,2})\s*([a-z]+)\s+(\d{4})/iu', $m[0], $q);
            [$d, $mon, $y] = [$q[1], mb_strtolower($q[2]), $q[3]];

            return Carbon::create((int) $y, self::MONTHS[$mon], (int) $d);
        } catch (\Throwable) {
            return null;
        }
    }

    private function clean(string $s): string
    {
        return trim(preg_replace('/\s+/u', ' ', $s));
    }
}

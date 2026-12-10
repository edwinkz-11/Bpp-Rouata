<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Commodity;
use App\Services\ImageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommodityController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->input('kategori');
        $category = array_key_exists((string) $category, Commodity::CATEGORIES) ? $category : null;

        $commodities = Commodity::active()->with('village')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('category')->orderBy('name')->get();

        return view('web.commodities', [
            'photos' => $this->fieldPhotos($commodities),
            'commodities' => $commodities,
            'activeCategory' => $category,
            'counts' => Commodity::active()->selectRaw('category, count(*) as c')->groupBy('category')->pluck('c', 'category'),
        ]);
    }

    /**
     * Foto dari kegiatan terbit yang judulnya menyebut nama komoditas (galeri, atau sampul jika galeri kosong).
     * Dicocokkan per kata utuh, supaya "lada" tidak ikut cocok dengan "ladang".
     *
     * @return array<int, \Illuminate\Support\Collection<int, array{url: string, caption: string}>>
     */
    private function fieldPhotos(Collection $commodities): array
    {
        $activities = Activity::published()->with('photos')->latest('activity_date')->latest('id')->get();

        return $commodities->mapWithKeys(function (Commodity $c) use ($activities) {
            $word = preg_quote(Str::before($c->name, ' '), '/');

            $photos = $activities
                ->filter(fn (Activity $a) => preg_match("/\b{$word}\b/iu", $a->title))
                ->flatMap(function (Activity $a) {
                    if ($a->photos->isNotEmpty()) {
                        return $a->photos->map(fn ($p) => ['url' => $p->url, 'caption' => $p->caption ?: $a->title]);
                    }

                    return $a->cover_image ? [['url' => ImageService::url($a->cover_image), 'caption' => $a->title]] : [];
                });

            return [$c->id => $photos->values()];
        })->all();
    }
}

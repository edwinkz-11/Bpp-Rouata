<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--keep=14 : Jumlah backup terbaru yang dipertahankan}
        {--files : Cadangkan juga foto dan dokumen unggahan ke berkas zip}
        {--keep-files=4 : Jumlah zip unggahan terbaru yang dipertahankan}';

    protected $description = 'Backup database ke storage/app/backups (MySQL lewat mysqldump, SQLite dengan menyalin file)';

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $stamp = now()->format('Ymd-His');

        $target = match ($config['driver']) {
            'sqlite' => $this->backupSqlite($config, "{$dir}/db-{$stamp}.sqlite"),
            'mysql', 'mariadb' => $this->backupMysql($config, "{$dir}/db-{$stamp}.sql"),
            default => null,
        };

        if (! $target) {
            $this->error("Driver database '{$config['driver']}' belum didukung untuk backup otomatis.");

            return self::FAILURE;
        }

        $this->prune($dir, 'db-', max(1, (int) $this->option('keep')));
        $this->info('Backup tersimpan: ' . $target);

        $ok = $this->copyOffsite($target, 'db-', (int) $this->option('keep'));

        if ($this->option('files')) {
            $zip = $this->backupFiles("{$dir}/files-{$stamp}.zip");

            if (! $zip) {
                return self::FAILURE;
            }

            $this->prune($dir, 'files-', max(1, (int) $this->option('keep-files')));
            $this->info('Foto dan dokumen tersimpan: ' . $zip);
            $ok = $this->copyOffsite($zip, 'files-', (int) $this->option('keep-files')) && $ok;
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }

    /** Zip isi storage/app/public (foto, video) dan storage/app/private (dokumen). */
    private function backupFiles(string $target): ?string
    {
        if (! class_exists(\ZipArchive::class)) {
            $this->error('Ekstensi PHP zip belum aktif, foto dan dokumen belum dicadangkan.');

            return null;
        }

        $zip = new \ZipArchive;

        if ($zip->open($target, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            $this->error('Berkas zip tidak bisa dibuat: ' . $target);

            return null;
        }

        foreach (['public', 'private'] as $name) {
            $zip->addEmptyDir($name);
            $root = storage_path("app/{$name}");

            foreach (File::isDirectory($root) ? File::allFiles($root) : [] as $file) {
                $zip->addFile($file->getPathname(), $name . '/' . str_replace('\\', '/', $file->getRelativePathname()));
            }
        }

        if (! $zip->close()) {
            File::delete($target);
            $this->error('Berkas zip gagal ditulis. Periksa sisa ruang disk.');

            return null;
        }

        return $target;
    }

    /** Salin ke BACKUP_COPY_PATH agar cadangan tidak hanya ada di satu disk. */
    private function copyOffsite(string $file, string $prefix, int $keep): bool
    {
        $path = config('routa.backup_copy_path');

        if (! $path) {
            return true;
        }

        if (! File::isDirectory($path) || ! @copy($file, $path . '/' . basename($file))) {
            $this->error('Salinan cadangan gagal ditulis ke: ' . $path);

            return false;
        }

        $this->prune($path, $prefix, max(1, $keep));
        $this->info('Salinan tersimpan di: ' . $path);

        return true;
    }

    private function backupSqlite(array $config, string $target): ?string
    {
        $source = $config['database'];

        if ($source === ':memory:') {
            // Basis data memori (dipakai pengujian) disalin lewat VACUUM INTO.
            DB::statement('VACUUM INTO ' . DB::getPdo()->quote($target));

            return $target;
        }

        return File::exists($source) && File::copy($source, $target) ? $target : null;
    }

    private function backupMysql(array $config, string $target): ?string
    {
        $process = new Process([
            'mysqldump',
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            '--user=' . $config['username'],
            '--single-transaction', '--routines', '--no-tablespaces',
            '--result-file=' . $target,
            $config['database'],
        ], null, ['MYSQL_PWD' => (string) $config['password']], null, 300);

        $process->run();

        if (! $process->isSuccessful()) {
            File::delete($target);
            $this->error(trim($process->getErrorOutput()) ?: 'mysqldump gagal. Pastikan mysqldump terpasang dan ada di PATH.');

            return null;
        }

        return $target;
    }

    private function prune(string $dir, string $prefix, int $keep): void
    {
        $files = collect(File::files($dir))
            ->filter(fn ($f) => preg_match('/^' . $prefix . '\d{8}-\d{6}\./', $f->getFilename()))
            ->sortByDesc(fn ($f) => $f->getFilename())
            ->values();

        $files->slice($keep)->each(fn ($f) => File::delete($f->getPathname()));
    }
}

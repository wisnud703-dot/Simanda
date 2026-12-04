<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class BackupController extends Controller
{
    public function index(): View
    {
        $disk = Storage::disk('backups');
        $files = collect($disk->allFiles())
            ->filter(fn (string $f) => str_ends_with($f, '.zip') || str_ends_with($f, '.sql'))
            ->map(fn (string $f) => [
                'path' => $f,
                'name' => basename($f),
                'size_kb' => round($disk->size($f) / 1024, 2),
                'last_modified' => date('d M Y, H:i', $disk->lastModified($f)),
                'timestamp' => $disk->lastModified($f),
            ])
            ->sortByDesc('timestamp')
            ->values();

        return view('admin.backup.index', compact('files'));
    }

    public function run(): RedirectResponse
    {
        try {
            // Prioritas 1: Spatie Laravel Backup (VPS / cPanel dengan mysqldump)
            $exitCode = Artisan::call('backup:run', ['--only-db' => true, '--disable-notifications' => true]);
            if ($exitCode === 0) {
                return back()->with('success', 'Backup database berhasil dibuat melalui Spatie Backup.');
            }
        } catch (\Throwable) {
            // Lanjutkan ke fallback PHP-PDO untuk Shared Hosting cPanel tanpa akses exec()/mysqldump
        }

        try {
            $filename = $this->createPurePhpSqlBackup();
            return back()->with('success', "Backup database ramah cPanel berhasil dibuat ({$filename}).");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membuat backup database: '.$e->getMessage());
        }
    }

    public function download(string $file): StreamedResponse
    {
        $disk = Storage::disk('backups');
        $match = collect($disk->allFiles())->first(fn (string $f) => basename($f) === basename($file));
        abort_unless($match && $disk->exists($match), 404);

        return $disk->download($match, basename($match));
    }

    public function destroy(string $file): RedirectResponse
    {
        $disk = Storage::disk('backups');
        $match = collect($disk->allFiles())->first(fn (string $f) => basename($f) === basename($file));

        if ($match && $disk->exists($match)) {
            $disk->delete($match);
            return back()->with('success', 'File backup berhasil dihapus.');
        }

        return back()->with('error', 'File backup tidak ditemukan.');
    }

    /**
     * Pure-PHP PDO SQL Dump fallback agar tetap berjalan di cPanel Shared Hosting
     * yang menonaktifkan fungsi proc_open()/exec()/mysqldump.
     */
    private function createPurePhpSqlBackup(): string
    {
        $pdo = DB::connection()->getPdo();
        $tables = DB::select('SHOW TABLES');
        $sql = "-- SiMANDA Desa Batuagung Database Backup\n-- Generated: ".now()->toDateTimeString()."\nSET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $tableObj) {
            $table = array_values((array) $tableObj)[0];
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = array_values((array) $create[0])[1] ?? '';

            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $values = array_map(
                    fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v),
                    (array) $row
                );
                $sql .= "INSERT INTO `{$table}` VALUES (".implode(', ', $values).");\n";
            }
            $sql .= "\n";
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $stamp = now()->format('Y-m-d-His');
        $zipName = "simanda-db-{$stamp}.zip";
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $zipPath = $dir.DIRECTORY_SEPARATOR.$zipName;
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $zip->addFromString("simanda-db-{$stamp}.sql", $sql);
            $zip->close();
            return $zipName;
        }

        Storage::disk('backups')->put("simanda-db-{$stamp}.sql", $sql);
        return "simanda-db-{$stamp}.sql";
    }
}

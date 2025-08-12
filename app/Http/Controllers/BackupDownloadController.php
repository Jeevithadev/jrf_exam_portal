<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BackupDownloadController extends Controller
{
    public function indexs()
    {
        return view('backupdownload');
    }

    public function index()

{

    $dbName = env('DB_DATABASE');

    //$dbName='epdb';

    $tables = DB::select('SHOW TABLES');

 
   $tableNames = array_map(function ($table) {
        return array_values((array)$table)[0];
    }, $tables);

    return view('backup.indexjrf', compact('tableNames'));

}

 

    public function show($table)

    {

        $dbName = env('DB_DATABASE');

 $tables = DB::select('SHOW TABLES');

$tableNames = array_map(function ($table) {
    return array_values((array) $table)[0];
}, $tables);

//return $tableNames;


    $columns = Schema::getColumnListing($table);
    $rows = DB::table($table)->get();

    return view('backup.indexjrf', compact('tableNames', 'table', 'columns', 'rows'));
    }

    public function export(Request $request, $table, $format)
{
    // Validate format
    if (!in_array($format, ['csv', 'excel'])) {
        abort(400, 'Invalid format.');
    }

    // Get data from DB
    $columns = Schema::getColumnListing($table);
    $rows = DB::table($table)->get();

    // Set filename
    $filename = $table . '_' . now()->format('Ymd_His') . '.' . ($format === 'csv' ? 'csv' : 'xls');

    // Set headers
    $headers = [
        'Content-Type' => $format === 'csv' ? 'text/csv' : 'application/vnd.ms-excel',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    // Create callback for streaming download
    $callback = function () use ($columns, $rows) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($rows as $row) {
            fputcsv($file, (array) $row);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


    public function downloadDatabase()
    {
        $dbName = env('DB_DATABASE');
        $user = env('DB_USERNAME');
        $host = env('DB_HOST', '127.0.0.1');
        $password = env('DB_PASSWORD');

        $filename = "backup-{$dbName}-" . date('Y-m-d_H-i-s') . ".sql";
        $path = storage_path("app/{$filename}");

        // Conditionally build the mysqldump command
        if (!empty($password)) {
            $command = "mysqldump -h {$host} -u {$user} -p'{$password}' {$dbName} > {$path}";
        } else {
            $command = "mysqldump -h {$host} -u {$user} --skip-password {$dbName} > {$path}";
        }

        \exec($command, $output, $result);

        if ($result !== 0 || !file_exists($path)) {
            return back()->with('error', 'Backup failed. Please check database access.');
        }

        return response()->download($path)->deleteFileAfterSend(true);
    }


    public function downloadStorage()
    {
        $folder = storage_path('app/public/uploads');
        $zipFileName = 'uploads-backup-' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path("app/{$zipFileName}");

        if (!file_exists($folder)) {
            return back()->with('error', 'Uploads folder not found.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($folder),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = 'uploads/' . substr($filePath, strlen($folder) + 1);

                    $zip->addFile($filePath, $relativePath);
                }
            }

            $zip->close();
        } else {
            return back()->with('error', 'Could not create ZIP file.');
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /*public function downloadDatabase()
{
    $dbName = env('DB_DATABASE');
    $user = env('DB_USERNAME');
    $host = env('DB_HOST', '127.0.0.1');
    $password = env('DB_PASSWORD');

    $filename = "backup-{$dbName}-" . date('Y-m-d_H-i-s') . ".sql";
    $tmpPath = storage_path("app/{$filename}");
    $finalPath = storage_path("app/public/{$filename}");

    if (!empty($password)) {
        $command = "mysqldump -h {$host} -u {$user} -p'{$password}' {$dbName} > {$tmpPath}";
    } else {
        $command = "mysqldump -h {$host} -u {$user} --skip-password {$dbName} > {$tmpPath}";
    }

    exec($command, $output, $result);

    if (!file_exists($tmpPath) || $result !== 0) {
        return back()->with('error', 'Database backup failed.');
    }

    // Move file to public storage so it's retained
    rename($tmpPath, $finalPath);

    return response()->download($finalPath);
}

public function downloadStorage()
{
    $folder = storage_path('app/public/uploads');
    $zipName = 'uploads-backup-' . date('Y-m-d_H-i-s') . '.zip';
    $tmpPath = storage_path("app/{$zipName}");
    $finalPath = storage_path("app/public/{$zipName}");

    if (!file_exists($folder)) {
        return back()->with('error', 'Uploads folder not found.');
    }

    $zip = new ZipArchive;
    if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($folder),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = 'uploads/' . substr($filePath, strlen($folder) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
        $zip->close();
    } else {
        return back()->with('error', 'Failed to create ZIP.');
    }

    // Move zip to public folder
    rename($tmpPath, $finalPath);

    return response()->download($finalPath);
}*/


    
}

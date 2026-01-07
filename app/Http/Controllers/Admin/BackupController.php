<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BackupController extends Controller
{
    // ✅ INI YANG KURANG
    public function index()
    {
        return view('admin.maintenance.index');
    }

    public function backupDatabase()
    {
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('app/' . $filename);

        $db = config('database.connections.mysql');

        $command = sprintf(
            'mysqldump -u%s -p%s %s > %s',
            $db['username'],
            $db['password'],
            $db['database'],
            $path
        );

        exec($command);

        return response()->download($path)->deleteFileAfterSend();
    }
}

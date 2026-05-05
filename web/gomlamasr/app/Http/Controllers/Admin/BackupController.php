<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function index()
    {
        $files = Storage::disk('local')->files('backups');

        $backups = collect($files)->map(function ($file) {
            return [
                'name' => basename($file),
                'size' => round(Storage::size($file) / 1024, 2), // KB
                'date' => Storage::lastModified($file),
                'path' => $file,
            ];
        })->sortByDesc('date');

        return view('admin.pages.backups.index', compact('backups'));
    }

    public function download($file)
    {
        return Storage::download('backups/' . $file);
    }
}

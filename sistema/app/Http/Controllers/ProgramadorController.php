<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Artisan;
use DB;

class ProgramadorController extends Controller
{
    public function generate_link()
    {
        File::link(
            storage_path('app/public'), public_path('storage')
        );
        return 'CORRECTO';
    }

    public function refresh()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');        
        Artisan::call('config:cache');
        return 'ACTUALIZADO';
    }

    public function clean_old()
    {
        $days = 90; // Obtener la cantidad de días desde el argumento
        $disk = Storage::disk("local");
        $files = $disk->allFiles('imagenes'); // Directorio donde están los archivos

        $deletedCount = 0;
        foreach ($files as $file) {
            $lastModified = Carbon::createFromTimestamp($disk->lastModified($file));
            if ($lastModified->lt(now()->subDays($days))) {
                $disk->delete($file);
                $deletedCount++;
            }
        }

        return 'SE ELIMIARON ' . $deletedCount . ' ARCHIVOS';
    }
}

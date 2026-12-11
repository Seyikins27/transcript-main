<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StorageFileController extends Controller
{
    public function show(string $path): StreamedResponse
    {
        $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        abort_if($cleanPath === '', 404);

        $disk = portal_storage_disk();
        $storage = Storage::disk($disk);

        if (! $storage->exists($cleanPath)) {
            // Fall back to 'public' if file was uploaded before switching disks
            if ($disk !== 'public' && Storage::disk('public')->exists($cleanPath)) {
                $storage = Storage::disk('public');
            } else {
                abort(404);
            }
        }

        return $storage->response($cleanPath);
    }
}

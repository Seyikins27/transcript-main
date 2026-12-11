<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

if (! function_exists('render_template')) {
    function render_template($template, array $vars)
    {
        $filename = 'tmp_view';

        $path = resource_path('views');

        View::addLocation($path);

        $filepath = $path . DIRECTORY_SEPARATOR . "$filename.blade.php";

        if (! file_exists($path)) {
            mkdir($path, 0777, true);
        }

        file_put_contents($filepath, trim($template));

        $rendered = (View::make($filename, $vars))->render();

        return $rendered;
    }
}

if (! function_exists('portal_storage_disk')) {
    function portal_storage_disk(): string
    {
        $disk = (string) (config('filament.default_filesystem_disk') ?: config('filesystems.default', 'public'));

        return array_key_exists($disk, config('filesystems.disks', [])) ? $disk : 'public';
    }
}

if (! function_exists('portal_storage_url')) {
    function portal_storage_url(?string $path, ?string $disk = null): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $activeDisk = $disk ?: portal_storage_disk();
        $driver = config("filesystems.disks.{$activeDisk}.driver");

        if ($activeDisk === 'local' || ($driver === 'local' && empty(config("filesystems.disks.{$activeDisk}.url")))) {
            return route('storage.file', ['path' => ltrim($path, '/')]);
        }

        try {
            $storage = Storage::disk($activeDisk);
            if ($driver === 's3' && method_exists($storage, 'temporaryUrl')) {
                // If an explicit CDN/public URL is configured, use url(); otherwise temporaryUrl ensures private buckets also render.
                if (! empty(config("filesystems.disks.{$activeDisk}.url"))) {
                    return $storage->url($path);
                }

                return $storage->temporaryUrl($path, now()->addMinutes(30));
            }

            return $storage->url($path);
        } catch (Throwable) {
            return route('storage.file', ['path' => ltrim($path, '/')]);
        }
    }
}

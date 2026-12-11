<?php

use Illuminate\Support\Facades\View;

if(! function_exists('render_template')){
    function render_template ($template, array $vars)
    {
        $filename = 'tmp_view';

        $path = resource_path('views');

        View::addLocation($path);
    
        $filepath = $path . DIRECTORY_SEPARATOR . "$filename.blade.php";
    
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
    
        file_put_contents($filepath, trim($template));
    
        $rendered = (View::make($filename, $vars))->render();
    
        //unlink($filepath);
    
        return $rendered;
    }
}
<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Number;
use Str;
use File;
class GalleryController extends Controller
{
    public function __invoke()
    {
        return view(
            'static.gallery',
            ['images'=> $this->getImages()]
        );
    }

    protected function getImages()
    {
        $path = public_path('images/gallery/');

        return collect(File::files($path))
        ->filter(function ($file) {
            return in_array(
                strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                
                });


    }


}
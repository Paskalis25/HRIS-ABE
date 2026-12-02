<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class GuideController extends Controller
{
    private function locale(): string
    {
        $locale = config('app.locale', 'id');

        return array_key_exists($locale, config('guides', [])) ? $locale : 'en';
    }

    public function index()
    {
        $locale = $this->locale();
        $guides = config('guides.'.$locale, []);

        return view('guides.index', compact('guides', 'locale'));
    }

    public function show(string $slug)
    {
        $locale = $this->locale();
        $guides = config('guides.'.$locale, []);
        abort_unless(array_key_exists($slug, $guides), 404);

        $path = resource_path('guides/'.$locale.'/'.$slug.'.md');
        if (! File::exists($path)) {
            $path = resource_path('guides/en/'.$slug.'.md');
        }
        abort_unless(File::exists($path), 404);

        $content = File::get($path);
        $title = $guides[$slug];

        return view('guides.show', compact('title', 'content', 'locale'));
    }
}

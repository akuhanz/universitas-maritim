<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::orderByDesc('published_at')->orderByDesc('id')->paginate(6);

        return view('berita.index', compact('news'));
    }

    public function show(string $slug): View
    {
        $article = News::where('slug', $slug)->firstOrFail();

        $relatedNews = News::where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('berita.show', compact('article', 'relatedNews'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = PortalDummyData::paginate(PortalDummyData::news(), 6);

        return view('berita.index', compact('news'));
    }

    public function show(string $slug): View
    {
        $allNews = PortalDummyData::news();
        $article = PortalDummyData::findBySlug($allNews, $slug);

        abort_if($article === null, 404);

        $relatedNews = array_values(array_slice(
            array_filter($allNews, fn (array $item) => $item['slug'] !== $slug),
            0,
            3
        ));

        return view('berita.show', compact('article', 'relatedNews'));
    }
}

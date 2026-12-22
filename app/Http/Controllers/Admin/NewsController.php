<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\PortalMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::with('user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.news.index', compact('news', 'search'));
    }

    public function create(): View
    {
        $article = null;

        return view('admin.news.form', compact('article'));
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if (blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'), PortalMedia::NEWS_PREFIX);
        }

        News::create($data);

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        $article = $news;

        return view('admin.news.form', compact('article'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $oldImage = $news->image;

        if (blank($data['published_at'] ?? null)) {
            unset($data['published_at']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'), PortalMedia::NEWS_PREFIX);
        }

        $news->update($data);

        if (isset($data['image'])) {
            PortalMedia::delete($oldImage);
        }

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $image = $news->image;
        $news->delete();
        PortalMedia::delete($image);

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil dihapus.');
    }
}

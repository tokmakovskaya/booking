<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class NewsController extends BaseController
{
    public function index(): View
    {
        $items = $this->publishedNews()
            ->latest('published_at')
            ->orderByDesc('id')
            ->get();

        return view('news.index', compact('items'));
    }

    public function show(string $id): View
    {
        $item = $this->publishedNews()->findOrFail($id);

        return view('news.detail', compact('item'));
    }

    private function publishedNews(): Builder
    {
        return News::query()
            ->where('is_active', true)
            ->where('published_at', '<=', now());
    }
}

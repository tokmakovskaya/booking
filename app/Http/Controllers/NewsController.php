<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends BaseController
{
    public function homepage(): View
    {
        $items = News::published()->limit(3)->get();

        return view('welcome', compact('items'));
    }

    public function index(): View
    {
        $items = News::published()->get();

        return view('news.index', compact('items'));
    }

    public function show(string $id): View
    {
        $item = News::published()->findOrFail($id);

        return view('news.detail', compact('item'));
    }
}

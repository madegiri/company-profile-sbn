<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    //
    private const PER_PAGE = 3;

    public function index()
    {
        return view('public.news.index', [
            'news' => News::query()->latest()->paginate(self::PER_PAGE),
        ]);
    }

    public function show(News $news)
    {
        $news->load('user');

        $otherNews = News::query()
            ->whereKeyNot($news->getKey())
            ->latest()
            ->take(3)
            ->get();

        return view('public.news.show', [
            'news' => $news,
            'otherNews' => $otherNews,
        ]);
    }
}

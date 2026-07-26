<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NewsService;

class NewsController extends Controller
{
    public function __construct(protected NewsService $newsService) {}

    public function index()
    {
        $newsArticles = $this->newsService->getPaginated(12);
        return view('news.index', compact('newsArticles'));
    }

    /**
     * Trigger a fresh GNews topic-feed sync (called manually or via scheduler).
     */
    public function sync()
    {
        $result = $this->newsService->syncNews();

        $key = $result['success'] ? 'success' : 'error';
        return redirect()->route('news.index')->with($key, $result['message']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AnalysisArticle;
use App\Models\Country;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private const CATEGORIES = [
        'General', 'Trade Risk', 'Port Intelligence',
        'Currency & Economy', 'Weather Impact', 'Geopolitics',
        'Shipping & Logistics', 'Market Analysis',
    ];

    /**
     * Display a paginated list of published analysis articles for users.
     */
    public function index(Request $request)
    {
        $query = AnalysisArticle::with(['country', 'author'])
            ->where('status', 'Published')
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
            );
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', $countryId);
        }

        $articles   = $query->paginate(9)->withQueryString();
        $categories = self::CATEGORIES;
        $countries  = Country::orderBy('country_name')->get(['id', 'country_name']);

        return view('articles.index', compact('articles', 'categories', 'countries', 'search', 'category', 'countryId'));
    }

    /**
     * Display single analysis article details.
     */
    public function show(AnalysisArticle $article)
    {
        if ($article->status !== 'Published' && (!auth()->user() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $article->load(['country', 'author']);

        // Related articles in same category or country
        $relatedArticles = AnalysisArticle::where('status', 'Published')
            ->where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                $q->where('category', $article->category);
                if ($article->country_id) {
                    $q->orWhere('country_id', $article->country_id);
                }
            })
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}

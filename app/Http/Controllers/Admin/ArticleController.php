<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalysisArticle;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    private const CATEGORIES = [
        'General', 'Trade Risk', 'Port Intelligence',
        'Currency & Economy', 'Weather Impact', 'Geopolitics',
        'Shipping & Logistics', 'Market Analysis',
    ];

    public function index(Request $request)
    {
        $query = AnalysisArticle::with(['country', 'author'])->latest();

        if ($search = $request->input('search')) {
            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
            );
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $articles = $query->paginate(15)->withQueryString();
        return view('admin.articles.index', compact('articles', 'search'));
    }

    public function create()
    {
        $countries  = Country::orderBy('country_name')->get(['id', 'country_name']);
        $categories = self::CATEGORIES;
        return view('admin.articles.create', compact('countries', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'category'   => 'required|string|max:100',
            'country_id' => 'nullable|exists:countries,id',
            'summary'    => 'nullable|string|max:500',
            'content'    => 'nullable|string',
            'image'      => 'nullable|string|max:500',
            'status'     => 'required|in:Draft,Published',
        ]);

        $data['created_by'] = Auth::id();
        AnalysisArticle::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article created successfully.');
    }

    public function edit(AnalysisArticle $article)
    {
        $countries  = Country::orderBy('country_name')->get(['id', 'country_name']);
        $categories = self::CATEGORIES;
        return view('admin.articles.edit', compact('article', 'countries', 'categories'));
    }

    public function update(Request $request, AnalysisArticle $article)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:255',
            'category'   => 'required|string|max:100',
            'country_id' => 'nullable|exists:countries,id',
            'summary'    => 'nullable|string|max:500',
            'content'    => 'nullable|string',
            'image'      => 'nullable|string|max:500',
            'status'     => 'required|in:Draft,Published',
        ]);

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article updated successfully.');
    }

    public function destroy(AnalysisArticle $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')
            ->with('success', 'Article deleted successfully.');
    }
}

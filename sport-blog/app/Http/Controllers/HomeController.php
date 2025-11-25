<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Lấy từ khóa tìm kiếm từ header (name="s")
        $query = trim($request->input('s', ''));

        // Luôn load slider + sidebar
        $featured = Article::where('status', 'published')
            ->where('featured', 1)
            ->select('id', 'title', 'slug', 'summary', 'thumbnail', 'published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        $quickArticles = Article::where('status', 'published')
            ->select('id', 'title', 'slug', 'published_at')
            ->latest('published_at')
            ->take(5)
            ->get();

        $categories = Category::all();

        if ($query !== '') {
            // CÓ TÌM KIẾM → hiển thị kết quả
            $articles = Article::where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('summary', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%");
                })
                ->select('id', 'title', 'slug', 'summary', 'thumbnail', 'published_at', 'author_id', 'views')
                ->with('author:id,name')
                ->latest('published_at')
                ->paginate(10)
                ->appends(['s' => $query]);

            $searchCount = $articles->total();

            return view('home', compact(
                'featured', 'articles', 'quickArticles', 'categories', 'query', 'searchCount'
            ));
        }

        // KHÔNG TÌM KIẾM → hiển thị tin mới nhất bình thường
        $articles = Article::where('status', 'published')
            ->select('id', 'title', 'slug', 'summary', 'thumbnail', 'published_at', 'author_id', 'views')
            ->with('author:id,name')
            ->latest('published_at')
            ->paginate(10);

        return view('home', compact('featured', 'articles', 'quickArticles', 'categories'));
    }
}
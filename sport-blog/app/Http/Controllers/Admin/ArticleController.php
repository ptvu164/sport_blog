<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with(['author', 'category'])
            ->withCount('comments')
            ->latest() // Cũ → Mới (hoặc latest() nếu muốn mới nhất lên đầu)
            ->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    // app/Http/Controllers/Admin/ArticleController.php

    public function create(): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.create', compact('categories', 'tags'));
        // KHÔNG truyền $article
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // SINH SLUG (giữ nguyên code cũ của bạn)
        $baseSlug = \Str::slug($data['title']);
        $slug = $baseSlug;
        $i = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;

        // QUAN TRỌNG NHẤT: Editor KHÔNG được tự publish
        if (auth()->user()->role != 1) { // != 1 nghĩa là không phải admin
            $data['status'] = 'pending';
        }

        $data['author_id'] = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        $article = Article::create($data);
        $article->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.articles.index')
            ->with('success', auth()->user()->role == 1 
                ? 'Thêm bài viết thành công!' 
                : 'Bài viết đã được gửi chờ duyệt!');
    }

    public function show(Article $article): View
    {
        $article->load(['author', 'category', 'tags', 'comments.user']);
        $article->incrementViews();
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.edit', compact('article', 'categories', 'tags'));
    }

   public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();

        // Nếu để trống slug hoặc tiêu đề thay đổi → sinh lại slug
        if (empty($data['slug']) || $data['title'] !== $article->getOriginal('title')) {
            $baseSlug = \Str::slug($data['title']);
            $slug     = $baseSlug;
            $i        = 1;
            while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        // Editor không được tự publish khi sửa
        if (auth()->user()->role !== 1 && $data['status'] === 'published') {
            $data['status'] = 'pending';
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                \Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($data['status'] === 'published' && is_null($article->published_at)) {
            $data['published_at'] = now();
        }

        $article->update($data);
        $article->tags()->sync($request->input('tags', []));

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->thumbnail) {
            \Storage::disk('public')->delete($article->thumbnail);
        }
        $article->delete();

        return back()->with('success', 'Xóa bài viết thành công!');
    }
    public function publish(Article $article): RedirectResponse
    {
        // Chỉ admin mới được duyệt
        if (auth()->user()->role != 1) {
            abort(403);
        }

        $article->update([
            'status' => 'published',
            'published_at' => now()
        ]);

        return back()->with('success', 'Đã duyệt và đăng bài thành công!');
    }
}
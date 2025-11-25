<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = auth()->user()->articles()
            ->with('category')
            ->withCount('comments')
            ->latest()
            ->paginate(15);

        return view('author.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('author.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'slug'        => 'nullable|string|unique:articles,slug|max:200',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3048',
            // Không validate status nữa vì ta tự gán
        ]);

        // TỰ ĐỘNG GÁN TRẠNG THÁI THEO NÚT BẤM
        $validated['status'] = $request->action === 'draft' ? 'draft' : 'pending';
        $validated['author_id'] = auth()->id();

        // Tự động sinh slug (nếu trống)
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            $original = $validated['slug'];
            $i = 1;
            while (Article::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $original . '-' . $i++;
            }
        }

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        Article::create($validated);

        $msg = $validated['status'] === 'pending'
            ? 'Bài viết đã được gửi chờ duyệt thành công!'
            : 'Bài viết đã được lưu dưới dạng bản nháp.';

        return redirect()->route('author.articles.index')->with('success', $msg);
    }

    public function edit(Article $article)
    {
        $this->authorizeArticle($article);
        return view('author.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeArticle($article);

        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'slug'        => 'nullable|string|unique:articles,slug,'.$article->id.'|max:200',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3048',
        ]);

        // Tác giả chỉ được chọn lưu nháp hoặc gửi duyệt lại
        $validated['status'] = $request->action === 'draft' ? 'draft' : 'pending';

        // Xử lý slug và thumbnail giống store()...
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        // (giữ nguyên phần kiểm tra trùng slug như trước)

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                \Storage::disk('public')->delete($article->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($validated);

        $msg = $validated['status'] === 'pending'
            ? 'Đã cập nhật và gửi duyệt lại thành công!'
            : 'Đã cập nhật bản nháp thành công!';

        return redirect()->route('author.articles.index')->with('success', $msg);
    }

    public function destroy(Article $article)
    {
        $this->authorizeArticle($article);
        $article->delete();
        return back()->with('success', 'Xóa bài thành công!');
    }

    private function authorizeArticle(Article $article)
    {
        if ($article->author_id !== auth()->id()) {
            abort(403);
        }
    }
}
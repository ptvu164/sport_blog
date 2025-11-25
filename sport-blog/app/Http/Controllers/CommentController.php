<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Gửi bình luận (bắt buộc đăng nhập)
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'content'   => 'required|string|min:5|max:2000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // Tự động lọc sạch HTML, JS, PHP...
        $content = strip_tags(trim($request->content));

        if (empty($content)) {
            return back()->with('error', 'Nội dung bình luận không được để trống hoặc chỉ chứa ký tự đặc biệt.');
        }

        Comment::create([
            'article_id'  => $article->id,
            'user_id'     => auth()->id(),
            'parent_id'   => $request->parent_id ?? null,
            'content'     => $content,
            'is_approved' => false, // Chờ duyệt (bạn có thể đổi thành true nếu muốn hiện luôn)
        ]);

        return back()
            ->with('success', 'Bình luận của bạn đã được gửi thành công! Đang chờ duyệt.')
            ->withFragment('comments');
    }

    // Admin duyệt bình luận
    public function approve(Comment $comment)
    {
        if (!auth()->user()->role == 1) { // Chỉ admin (role = 1)
            abort(403);
        }

        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Đã duyệt bình luận thành công!');
    }

    // Admin xóa bình luận
    public function destroy(Comment $comment)
    {
        if (!auth()->user()->role == 1) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Đã xóa bình luận!');
    }
}
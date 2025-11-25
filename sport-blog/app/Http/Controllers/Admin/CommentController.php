<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['article', 'user'])
            ->latest()
            ->paginate(20);

        $pendingCount = Comment::where('is_approved', false)->count();

        return view('admin.comments.index', compact('comments', 'pendingCount'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Đã duyệt bình luận thành công!');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Đã xóa bình luận!');
    }
}
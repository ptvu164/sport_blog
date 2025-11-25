@extends('layouts.admin')
@section('title', 'Quản lý bình luận')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 text-info fw-bold">Quản lý bình luận</h4>
        <small class="text-muted">
            Có <span class="badge bg-warning text-dark">{{ $pendingCount }}</span> bình luận đang chờ duyệt
        </small>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nội dung</th>
                        <th>Bài viết</th>
                        <th>Người bình luận</th>
                        <th>Thời gian</th>
                        <th width="180" class="text-center">Trạng thái</th>
                        <th width="120" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $cmt)
                    <tr>
                        <td>{{ $loop->iteration + $comments->firstItem() - 1 }}</td>
                        <td>
                            <p class="mb-1 line-clamp-2">{{ $cmt->content }}</p>
                        </td>
                        <td>
                            <a href="{{ route('article.show', $cmt->article->slug) }}" target="_blank" class="text-primary">
                                {{ Str::limit($cmt->article->title, 40) }}
                            </a>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $cmt->user->avatar ?? asset('images/avatar-default.png') }}" 
                                     class="w-8 h-8 rounded-full" alt="">
                                <span>{{ $cmt->user->name ?? 'Người dùng đã xóa' }}</span>
                            </div>
                        </td>
                        <td>{{ $cmt->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            @if($cmt->is_approved)
                                <span class="badge bg-success">Đã duyệt</span>
                            @else
                                <span class="badge bg-warning text-dark">Chờ duyệt</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(!$cmt->is_approved)
                                <form action="{{ route('admin.comments.approve', $cmt) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Duyệt
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.comments.destroy', $cmt) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Xóa bình luận này?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Chưa có bình luận nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-transparent">
        {{ $comments->links() }}
    </div>
</div>
@endsection
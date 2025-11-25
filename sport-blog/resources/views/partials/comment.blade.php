
@php
    $margin = $comment->parent_id ? 'ml-0 sm:ml-16' : '';
@endphp

<div class="bg-white p-5 rounded-xl shadow-sm border {{ $margin }} transition-all hover:shadow-md" id="comment-{{ $comment->id }}">
    <div class="flex gap-4">
        <img src="{{ $comment->user->avatar ?? asset('images/avatar-default.png') }}" 
             class="w-11 h-11 rounded-full object-cover flex-shrink-0" 
             alt="{{ $comment->user->name }}">

        <div class="flex-1">
            <div class="flex items-center gap-3 mb-2">
                <strong class="text-lg text-gray-800">{{ $comment->user->name }}</strong>
                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $comment->content }}</p>

            <!-- Nút trả lời -->
            @auth
                <button onclick="toggleReplyForm({{ $comment->id }})" 
                        class="mt-4 text-sm font-medium text-red-600 hover:text-red-700">
                    Trả lời
                </button>
            @endauth

            <!-- Form trả lời (ẩn hiện) -->
            @auth
                <div id="reply-form-{{ $comment->id }}" class="mt-4 hidden">
                    <form action="{{ route('comments.store', $article ?? $comment->article) }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <div class="flex gap-3">
                            <textarea name="content" rows="2" required 
                                      class="flex-1 p-3 border rounded-lg text-sm focus:ring-2 focus:ring-red-500"
                                      placeholder="Viết câu trả lời..."></textarea>
                            <div class="flex flex-col gap-2">
                                <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium">
                                    Gửi
                                </button>
                                <button type="button" onclick="toggleReplyForm({{ $comment->id }})" 
                                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">
                                    Hủy
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endauth

            <!-- Hiển thị các reply -->
            @if($comment->replies()->approved()->count() > 0)
                <div class="mt-6 space-y-4">
                    @foreach($comment->replies()->approved()->with('user')->latest()->get() as $reply)
                        @include('partials.comment', ['comment' => $reply])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleReplyForm(id) {
    const form = document.getElementById('reply-form-' + id);
    form.classList.toggle('hidden');
}
</script>
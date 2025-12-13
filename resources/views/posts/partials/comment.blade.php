<div class="flex space-x-4 mb-4" id="comment-{{ $comment->id }}">
    <div class="flex-shrink-0">
        <div
            class="h-10 w-10 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-sm">
            {{ substr($comment->user->name, 0, 2) }}
        </div>
    </div>
    <div class="flex-grow">
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
            <div class="flex justify-between items-center mb-2">
                <h5 class="font-bold text-gray-900">{{ $comment->user->name }}</h5>
                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-gray-700 text-sm mb-3">{{ $comment->content }}</p>

            <div x-data="{ replyOpen: false }">
                @auth
                    <button @click="replyOpen = !replyOpen"
                        class="text-xs font-semibold text-primary-600 hover:text-primary-800 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                        </svg>
                        Reply
                    </button>

                    <div x-show="replyOpen" x-cloak class="mt-3">
                        <form @submit.prevent="submitReply($event, {{ $comment->id }})">
                            <textarea
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 text-sm placeholder-gray-400 resize-none"
                                rows="3" placeholder="Write a reply..." required></textarea>
                            <div class="mt-3 flex justify-end space-x-2">
                                <button type="button" @click="replyOpen = false"
                                    class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 font-medium">Cancel</button>
                                <button type="submit"
                                    class="px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors">Post
                                    Reply</button>
                            </div>
                        </form>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Nested Replies -->
        @if($comment->replies->count() > 0)
            <div class="mt-4 pl-4 border-l-2 border-gray-100">
                @foreach($comment->replies as $reply)
                    @include('posts.partials.comment', ['comment' => $reply])
                @endforeach
            </div>
        @endif
    </div>
</div>
@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="bg-white min-h-screen pb-20">
        <!-- Header Image -->
        <div class="h-[300px] sm:h-[350px] md:h-[400px] w-full relative overflow-hidden bg-gray-900">
            <div class="absolute inset-0 bg-cover bg-center opacity-40 grayscale"
                style="background-image: url('{{ $post->image }}');"></div>
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 md:p-8 pb-20 sm:pb-24">
                <div class="max-w-4xl mx-auto">
                    <a href="{{ route('categories.show', $post->category) }}"
                        class="inline-block px-3 py-1 mb-3 sm:mb-4 rounded-md bg-white/10 text-white text-xs font-medium tracking-wide border border-white/20 hover:bg-white/20 transition-colors">
                        {{ $post->category->name }}
                    </a>
                    <h1
                        class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-3 sm:mb-4 leading-tight tracking-tight">
                        {{ $post->title }}
                    </h1>
                    <div class="flex flex-wrap items-center text-gray-300 text-xs sm:text-sm gap-2 sm:gap-0 sm:space-x-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $post->user->name }}
                        </span>
                        <span>&bull;</span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                        <span>&bull;</span>
                        <span>{{ $post->comments->count() }} Comments</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-[15px] relative z-10">
            <!-- Content Card -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-5 sm:p-8 md:p-12 mb-8 sm:mb-12">
                <div
                    class="prose prose-lg max-w-none prose-headings:font-bold prose-headings:text-gray-900 prose-p:text-gray-700 prose-a:text-primary-600 hover:prose-a:text-primary-700">
                    {!! $post->content !!}
                </div>

                <!-- Interact Bar -->
                <div class="mt-8 sm:mt-12 pt-6 sm:pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
                    x-data="likeSystem()">
                    <div class="flex items-center space-x-6">
                        <button @click="toggleLike" class="flex items-center space-x-2 group focus:outline-none"
                            :class="liked ? 'text-red-600' : 'text-gray-500'">
                            <div class="p-2 rounded-full transition-colors group-hover:bg-red-50"
                                :class="liked ? 'bg-red-50' : ''">
                                <svg class="w-6 h-6 transform transition-transform group-hover:scale-110"
                                    :class="liked ? 'fill-current' : 'fill-none stroke-current'" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-semibold text-base sm:text-lg" x-text="count + ' Likes'"></span>
                        </button>

                        <a href="#comments"
                            class="flex items-center space-x-2 text-gray-500 hover:text-primary-600 transition-colors">
                            <div class="p-2 rounded-full hover:bg-primary-50 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-semibold text-base sm:text-lg">{{ $post->comments->count() }} Comments</span>
                        </a>
                    </div>

                    <div class="flex space-x-2">
                        <!-- Share buttons placeholders -->
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div id="comments" class="max-w-3xl mx-auto" x-data="commentSystem()">
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6 sm:mb-8">Discussion</h3>

                @auth
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6 sm:mb-8">
                        <form @submit.prevent="submitComment">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Leave a comment</h4>
                            <textarea x-model="newComment"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 mb-4 text-base placeholder-gray-400 resize-none"
                                rows="4" placeholder="Join the discussion..." required></textarea>
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors shadow-sm disabled:opacity-50"
                                    :disabled="submitting">
                                    <span x-show="!submitting">Post Comment</span>
                                    <span x-show="submitting">Posting...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="bg-primary-50 rounded-xl p-6 mb-8 text-center border border-primary-100">
                        <p class="text-primary-800 font-medium mb-2">Join the conversation</p>
                        <p class="text-sm text-primary-600 mb-4">Please log in to leave a comment and like posts.</p>
                        <a href="/login"
                            class="inline-block px-6 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">Log
                            In</a>
                    </div>
                @endauth

                <!-- Comments List -->
                <div class="space-y-6" id="comments-list">
                    @foreach($post->comments->where('parent_id', null) as $comment)
                        @include('posts.partials.comment', ['comment' => $comment])
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        function likeSystem() {
            return {
                liked: {{ $post->likes()->where('user_id', Auth::id())->exists() ? 'true' : 'false' }},
                count: {{ $post->likes()->count() }},
                async toggleLike() {
                    @auth
                                            try {
                            const response = await axios.post('{{ route('likes.toggle', $post) }}');
                            this.liked = response.data.liked;
                            this.count = response.data.count;
                        } catch (error) {
                            console.error('Error toggling like:', error);
                        }
                    @else
                        window.location.href = '/login';
                    @endauth
                            }
            }
        }

        function commentSystem() {
            return {
                newComment: '',
                submitting: false,

                createCommentHTML(comment) {
                    const initials = comment.user.name.substring(0, 2).toUpperCase();
                    return `
                                    <div class="flex space-x-4 mb-4 animate-fade-in" id="comment-${comment.id}">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-sm">
                                                ${initials}
                                            </div>
                                        </div>
                                        <div class="flex-grow">
                                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                                <div class="flex justify-between items-center mb-2">
                                                    <h5 class="font-bold text-gray-900">${comment.user.name}</h5>
                                                    <span class="text-xs text-gray-500">just now</span>
                                                </div>
                                                <p class="text-gray-700 text-sm mb-3">${this.escapeHtml(comment.content)}</p>
                                            </div>
                                        </div>
                                    </div>
                                `;
                },

                escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                },

                async submitComment() {
                    if (!this.newComment.trim() || this.submitting) return;

                    const content = this.newComment;
                    this.submitting = true;

                    try {
                        const response = await axios.post('{{ route('comments.store', $post) }}', {
                            content: content
                        });

                        // Add comment to DOM instantly
                        const commentsList = document.getElementById('comments-list');
                        const newCommentHtml = this.createCommentHTML(response.data.comment);
                        commentsList.insertAdjacentHTML('afterbegin', newCommentHtml);

                        // Clear the input
                        this.newComment = '';

                        // Update comment count in the interact bar
                        const commentCountEl = document.querySelector('a[href="#comments"] span');
                        if (commentCountEl) {
                            const currentCount = parseInt(commentCountEl.textContent) || 0;
                            commentCountEl.textContent = `${currentCount + 1} Comments`;
                        }

                        Toast.success('Comment Posted!', 'Your comment has been added.');

                    } catch (error) {
                        console.error('Error posting comment:', error);
                        Toast.error('Failed!', 'Could not post comment. Please try again.');
                    } finally {
                        this.submitting = false;
                    }
                },

                async submitReply(event, parentId) {
                    const form = event.target;
                    const textarea = form.querySelector('textarea');
                    const content = textarea.value;
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const replyContainer = form.closest('[x-data]');

                    if (!content.trim()) return;

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Posting...';

                    try {
                        const response = await axios.post('{{ route('comments.store', $post) }}', {
                            content: content,
                            parent_id: parentId
                        });

                        // Find parent comment and add reply
                        const parentComment = document.getElementById(`comment-${parentId}`);
                        let repliesContainer = parentComment.querySelector('.replies-container');

                        if (!repliesContainer) {
                            // Create replies container if it doesn't exist
                            const parentContent = parentComment.querySelector('.flex-grow');
                            repliesContainer = document.createElement('div');
                            repliesContainer.className = 'mt-4 pl-4 border-l-2 border-gray-100 replies-container';
                            parentContent.appendChild(repliesContainer);
                        }

                        const replyHtml = this.createCommentHTML(response.data.comment);
                        repliesContainer.insertAdjacentHTML('beforeend', replyHtml);

                        // Clear the textarea and hide the form
                        textarea.value = '';

                        // Use Alpine's _x_dataStack to close the reply form
                        if (replyContainer && replyContainer._x_dataStack) {
                            replyContainer._x_dataStack[0].replyOpen = false;
                        }

                        Toast.success('Reply Posted!', 'Your reply has been added.');

                    } catch (error) {
                        console.error('Error replying:', error);
                        Toast.error('Failed!', 'Could not post reply. Please try again.');
                    }

                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Post Reply';
                }
            }
        }
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
@endsection
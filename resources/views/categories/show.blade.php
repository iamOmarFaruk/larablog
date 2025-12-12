@extends('layouts.app')

@section('content')
    <div class="bg-gray-900 py-16 text-center text-white mb-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center opacity-20 grayscale"
            style="background-image: url('{{ $category->image }}');"></div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">{{ $category->name }}</h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                {{ $category->description ?? 'Explore articles in ' . $category->name }}</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col h-full group">
                        <a href="{{ route('posts.show', $post) }}" class="relative block h-48 overflow-hidden">
                            <img src="{{ $post->image }}" alt="{{ $post->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </a>
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center text-xs text-gray-500 mb-3 space-x-2">
                                <span>{{ $post->created_at->format('M d, Y') }}</span>
                                <span>&bull;</span>
                                <span>{{ $post->user->name }}</span>
                            </div>
                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition-colors">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <div class="text-gray-600 mb-4 line-clamp-3 text-sm flex-1">
                                {!! Str::limit(strip_tags($post->content), 120) !!}
                            </div>
                            <a href="{{ route('posts.show', $post) }}"
                                class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                                Read More
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-100">
                <svg class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900">No posts found</h3>
                <p class="text-gray-500 mt-2">There are no articles in this category yet. Check back later!</p>
                <a href="/"
                    class="mt-6 inline-flex items-center px-4 py-2 border border-blue-600 shadow-sm text-sm font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50">
                    Back to Home
                </a>
            </div>
        @endif
    </div>
@endsection
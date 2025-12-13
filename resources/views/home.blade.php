@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section with Parallax -->
    <!-- Hero Slider Section -->
    <div class="hero-swiper swiper h-[450px] sm:h-[500px] md:h-[600px] w-full relative group">
        <div class="swiper-wrapper">
            @foreach($sliderPosts as $post)
                <div class="swiper-slide relative flex items-center justify-center overflow-hidden">
                    <div class="absolute inset-0 z-0 bg-cover bg-center" style="background-image: url('{{ $post->image }}');">
                        <div class="absolute inset-0 bg-secondary-900/60 mix-blend-multiply"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/90 via-transparent to-transparent">
                        </div>
                    </div>

                    <div class="relative z-10 flex items-center justify-center w-full h-full px-4 sm:px-6">
                        <div class="text-center max-w-4xl mx-auto">
                            <a href="{{ route('categories.show', $post->category) }}"
                                class="inline-block px-4 py-1.5 sm:px-5 sm:py-2 mb-4 sm:mb-6 rounded-full bg-white/10 text-white text-xs sm:text-sm font-semibold backdrop-blur-md border border-white/20 hover:bg-white/20 transition-all animate-fade-in-up stagger-1">
                                {{ $post->category->name }}
                            </a>
                            <h1
                                class="text-2xl sm:text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4 sm:mb-6 tracking-tight leading-tight animate-fade-in-up stagger-2">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-primary-300 transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h1>
                            <p
                                class="text-sm sm:text-lg md:text-xl text-gray-200/90 mb-6 sm:mb-10 leading-relaxed max-w-2xl mx-auto line-clamp-2 hidden sm:block animate-fade-in-up stagger-3">
                                {!! Str::limit(strip_tags($post->content), 150) !!}
                            </p>
                            <div class="animate-fade-in-up stagger-4">
                                <a href="{{ route('posts.show', $post) }}"
                                    class="inline-flex items-center px-6 py-3 sm:px-8 sm:py-4 text-sm sm:text-base font-semibold rounded-full text-secondary-900 bg-white hover:bg-gray-100 hover:shadow-xl transition-all cursor-pointer shadow-lg">
                                    Read Article
                                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Navigation (hidden on mobile) -->
        <div class="swiper-button-next !text-white/50 hover:!text-white transition-colors !hidden sm:!flex"></div>
        <div class="swiper-button-prev !text-white/50 hover:!text-white transition-colors !hidden sm:!flex"></div>

        <!-- Pagination -->
        <div class="swiper-pagination !bottom-8"></div>
    </div>

    <!-- Category Section -->
    <div class="py-12 sm:py-20 bg-white relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-16">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 md:text-4xl">Browse Categories</h2>
                <p class="mt-3 sm:mt-4 text-base sm:text-xl text-gray-500">Find the topics that interest you most.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                        class="group relative rounded-2xl overflow-hidden aspect-[4/3] shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <img src="{{ $category->image }}" alt="{{ $category->name }}"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition-colors">
                        </div>
                        <div class="absolute bottom-0 left-0 p-4 w-full">
                            <h3 class="text-white text-xl font-bold mb-1">{{ $category->name }}</h3>
                            <p class="text-gray-300 text-sm font-medium">{{ $category->posts_count }} Articles</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Posts Section -->
    <div id="recent-posts" class="py-12 sm:py-20 bg-gray-50 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-16">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 md:text-4xl">Recent Insights</h2>
                <p class="mt-3 sm:mt-4 text-base sm:text-xl text-gray-500">The latest articles from our community.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($recentPosts as $post)
                    <article
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col h-full group">
                        <a href="{{ route('posts.show', $post) }}" class="relative block h-48 overflow-hidden">
                            <img src="{{ $post->image }}" alt="{{ $post->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute top-4 left-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary-600 backdrop-blur-sm shadow-sm">
                                    {{ $post->category->name }}
                                </span>
                            </div>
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

            <div class="mt-12 text-center">
                <a href="{{ route('categories.index') }}"
                    class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    View All Categories
                </a>
            </div>
        </div>
    </div>
@endsection
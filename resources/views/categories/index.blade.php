@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-10 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-16">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900">All Categories</h1>
                <p class="mt-3 sm:mt-4 text-base sm:text-xl text-gray-500">Explore our diverse range of topics.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        <div class="h-32 sm:h-40 overflow-hidden relative">
                            <img src="{{ $category->image }}" alt="{{ $category->name }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-colors"></div>
                        </div>
                        <div class="p-4 sm:p-6 text-center">
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1 group-hover:text-primary-600 transition-colors">
                                {{ $category->name }}</h3>
                            <p class="text-xs sm:text-sm text-gray-500">{{ $category->posts_count }} Articles</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="text-4xl font-bold text-gray-900">All Categories</h1>
                <p class="mt-4 text-xl text-gray-500">Explore our diverse range of topics.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        <div class="h-40 overflow-hidden relative">
                            <img src="{{ $category->image }}" alt="{{ $category->name }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-colors"></div>
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-primary-600 transition-colors">
                                {{ $category->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $category->posts_count }} Articles</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
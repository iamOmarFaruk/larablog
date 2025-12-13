@extends('layouts.admin')

@section('content')
    <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Edit Category</h2>
        <a href="{{ route('admin.categories.index') }}"
            class="text-primary-600 hover:text-primary-800 font-medium flex items-center text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            Back to List
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 lg:p-8 max-w-2xl mx-auto">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Category Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                    class="block w-full px-4 py-3 rounded-lg border-2 border-gray-200 shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500 focus:ring-opacity-20 transition-colors text-base placeholder-gray-400"
                    placeholder="Enter category name">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="block w-full px-4 py-3 rounded-lg border-2 border-gray-200 shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500 focus:ring-opacity-20 transition-colors text-base placeholder-gray-400"
                    placeholder="Enter category description (optional)">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Category Image</label>
                @if($category->image)
                    <div class="mb-3">
                        <img src="{{ $category->image }}" alt="{{ $category->name }}"
                            class="h-20 w-20 rounded-lg object-cover border-2 border-gray-200">
                    </div>
                @endif
                <div class="mt-1">
                    <input type="file" name="image" id="image" accept="image/*"
                        class="block w-full text-sm text-gray-600 border-2 border-gray-200 rounded-lg cursor-pointer bg-gray-50 focus:outline-none hover:bg-gray-100 transition-colors file:mr-4 file:py-3 file:px-6 file:rounded-l-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-600 file:text-white hover:file:bg-primary-700 file:cursor-pointer">
                </div>
                @error('image')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Recommended: PNG, JPG, or GIF (max 2MB)</p>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}"
                    class="inline-flex justify-center items-center px-6 py-3 border-2 border-gray-300 shadow-sm text-sm font-semibold rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center items-center px-6 py-3 border border-transparent shadow-sm text-sm font-semibold rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                    Update Category
                </button>
            </div>
        </form>
    </div>
@endsection
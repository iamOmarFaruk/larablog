@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Categories</h2>
        <a href="{{ route('admin.categories.create') }}"
            class="px-4 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-sm flex items-center justify-center text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Category
        </a>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Description</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Posts</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($category->image)
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full object-cover" src="{{ $category->image }}" alt="">
                                    </div>
                                @else
                                    <div
                                        class="flex-shrink-0 h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold">
                                        {{ substr($category->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                    <div class="text-sm text-gray-500">/{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate">{{ $category->description ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $category->posts_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('categories.show', $category) }}" target="_blank"
                                class="text-gray-600 hover:text-gray-900 mr-4">View Posts</a>
                            @can('update', $category)
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="text-primary-600 hover:text-primary-900 mr-4">Edit</a>
                            @endcan
                            @can('delete', $category)
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="confirmDelete(event, {title: 'Delete Category?', message: 'Are you sure you want to delete &quot;{{ $category->name }}&quot;? This action cannot be undone.'})">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $categories->links() }}
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-4">
        @forelse($categories as $category)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    @if($category->image)
                        <img class="h-12 w-12 rounded-full object-cover flex-shrink-0" src="{{ $category->image }}" alt="">
                    @else
                        <div
                            class="h-12 w-12 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold text-lg flex-shrink-0">
                            {{ substr($category->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-medium text-gray-900">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500">/{{ $category->slug }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $category->posts_count }} posts
                            </span>
                        </div>
                    </div>
                </div>
                @if($category->description)
                    <p class="text-xs text-gray-600 mt-3 line-clamp-2">{{ $category->description }}</p>
                @endif
                <div class="flex items-center justify-end gap-4 mt-4 pt-3 border-t border-gray-100">
                    <a href="{{ route('categories.show', $category) }}" target="_blank"
                        class="text-sm text-gray-600 hover:text-gray-900 font-medium">View Posts</a>
                    @can('update', $category)
                        <a href="{{ route('admin.categories.edit', $category) }}"
                            class="text-sm text-primary-600 hover:text-primary-900 font-medium">Edit</a>
                    @endcan
                    @can('delete', $category)
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium"
                                onclick="confirmDelete(event, {title: 'Delete Category?', message: 'Are you sure you want to delete &quot;{{ $category->name }}&quot;?'})">Delete</button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center text-gray-500">
                No categories found.
            </div>
        @endforelse
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
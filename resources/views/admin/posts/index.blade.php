@extends('layouts.admin')

@section('title', 'Posts')

@section('content')
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Posts</h2>
        <a href="{{ route('admin.posts.create') }}"
            class="px-4 py-2.5 sm:py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-sm flex items-center justify-center text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Post
        </a>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Title / Author</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Category</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($post->image)
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-lg object-cover" src="{{ $post->image }}" alt="">
                                    </div>
                                @else
                                    <div
                                        class="flex-shrink-0 h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 line-clamp-1">{{ $post->title }}</div>
                                    <div class="text-xs text-gray-500">by {{ $post->user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                {{ $post->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($post->status === 'published')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Published
                                </span>
                            @else
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $post->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @can('update', $post)
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                    class="text-primary-600 hover:text-primary-900 mr-4">Edit</a>
                            @endcan
                            @can('delete', $post)
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="confirmDelete(event, {title: 'Delete Post?', message: 'Are you sure you want to delete &quot;{{ $post->title }}&quot;? This action cannot be undone.'})">Delete</button>
                                </form>
                            @endcan
                            @cannot('update', $post)
                                @cannot('delete', $post)
                                    <span class="text-gray-400 text-xs">—</span>
                                @endcannot
                            @endcannot
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                            No posts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $posts->links() }}
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-4">
        @forelse($posts as $post)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-start gap-3">
                    @if($post->image)
                        <img class="h-12 w-12 rounded-lg object-cover flex-shrink-0" src="{{ $post->image }}" alt="">
                    @else
                        <div class="h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-xs text-gray-500 mt-1">by {{ $post->user->name }} · {{ $post->created_at->format('M d, Y') }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                {{ $post->category->name }}
                            </span>
                            @if($post->status === 'published')
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-4 mt-4 pt-3 border-t border-gray-100">
                    @can('update', $post)
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm text-primary-600 hover:text-primary-900 font-medium">Edit</a>
                    @endcan
                    @can('delete', $post)
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium"
                                onclick="confirmDelete(event, {title: 'Delete Post?', message: 'Are you sure you want to delete &quot;{{ $post->title }}&quot;?'})">Delete</button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center text-gray-500">
                No posts found.
            </div>
        @endforelse
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
    @if($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
    @else
        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400 italic">
            Pas d'image
        </div>
    @endif

    <div class="p-6">
        <h3 class="text-xl font-semibold mb-2 text-gray-900">{{ $post->title }}</h3>
        <p class="text-gray-600 mb-4 line-clamp-3">{{ $post->excerpt ?? Str::limit($post->content, 120) }}</p>
        
        <div class="flex items-center text-sm text-gray-500 mb-4 space-x-4">
            <span>{{ $post->published_at?->format('d M Y') }}</span>
            <span>•</span>
            <span>{{ $post->reading_time ?? 'Lecture rapide' }}</span>
        </div>
        
        <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 font-semibold hover:text-indigo-800 transition">
            Lire la suite →
        </a>
    </div>
</div>

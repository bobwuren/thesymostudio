<div class="bg-gray-50 rounded-lg p-6 shadow-md flex flex-col items-center text-center hover:shadow-lg transition-shadow duration-300">
    @if($photo)
        <img src="{{ asset($photo) }}" alt="{{ $name }}" class="w-20 h-20 rounded-full object-cover mb-4 border-4 border-indigo-600">
    @endif

    <p class="italic text-gray-700 mb-4">"{{ $content }}"</p>
    
    <h4 class="font-semibold text-indigo-700">{{ $name }}</h4>
</div>

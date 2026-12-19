<x-layout>
    <p class="flex justify-end mb-5">
        <a href="ideas/create" class="text-blue-500 hover:underline">+ Create a new idea</a>
    </p>
    @if (count($ideas))
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h1 class="text-2xl mb-2">Your ideas</h1>
            <ul>
                @foreach ($ideas as $idea)
                    <a href="/ideas/{{ $idea->id }}">
                        <li class="text-blue-600">{{ $idea->description }}</li>
                    </a>
                @endforeach
            </ul>
        </div>
    @endif
</x-layout>
<x-layout>
    <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <div class="mb-6">
        <h1 class="text-2xl mb-2">Your idea</h1>
        <p>{{ $idea->description }}</p>
        </div>
        <a href="/ideas/{{ $idea->id }}/edit"
            class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition">
            Edit Idea
        </a>
    </div>

</x-layout>
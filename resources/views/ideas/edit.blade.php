<x-layout>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">

        <form action="/ideas/{{ $idea->id }}" method="POST">
            @csrf
            @method('PATCH')
            <label for="description" class="block text-sm font-medium mb-2">
                Your idea
            </label>

            <textarea name="description" id="description" rows="3" placeholder="Write your idea here..."
                class="w-full rounded-lg border border-gray-300 p-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 resize-none">{{ $idea->description }}</textarea>

            <button type="submit"
                class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition">
                Edit Idea
            </button>

            <button type="submit"
                form="delete-idea-form"
                class="mt-4 bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition">
                Delete Idea
            </button>
        </form>

        <form action="/ideas/{{ $idea->id }}" method="POST" id="delete-idea-form">
            @csrf
            @method('DELETE')
        </form>
    </div>
</x-layout>
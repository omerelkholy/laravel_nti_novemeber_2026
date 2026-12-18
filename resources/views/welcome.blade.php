<x-layout title="Omer">
    @foreach ($ideas as $idea)
        <li>{{ $idea }}</li>
    @endforeach
    {{-- <h1 class="text-2xl mt-10">Welcome, {{ $name }}</h1> --}}
</x-layout>
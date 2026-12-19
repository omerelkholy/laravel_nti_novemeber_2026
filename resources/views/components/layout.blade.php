@props([
    "title" => "Hamada",
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="max-w-3xl mx-auto px-6 py-8">
        <x-nav />

        <main class="mt-10">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
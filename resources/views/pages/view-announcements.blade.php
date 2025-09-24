<x-news.layouts.app>
    <br><br>
    <a href="{{ route('home') }}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Regresar</a>
    <!-- Category name -->
    <p class="mt-6">Category:
        <a href="#" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">{{ $announcement->category->name }}</a>
    </p>
    <!-- Title -->
    <h2 class="text-4xl font-extrabold dark:text-white pt-4 pb-4">{{ $announcement->title }}</h2>
    <!-- Description -->
    <p class="mb-6 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 xl:px-48 dark:text-gray-400">{{ $announcement->description }}</p>
    <!-- Date -->
    <p class="mt-4 mb-4">Publicación: {{ $announcement->created_at->isoFormat('D/M/Y') }}</p>
    <!-- Image -->
    <figure class="max-w-lg">
        <img class="h-auto max-w-full rounded-lg" src="{{ $announcement->image }}" alt="{{ $announcement->title }}">
    </figure>
    <!-- Content -->
    <p class="mt-4 mb-3 text-gray-300 first-line:uppercase first-line:tracking-widest first-letter:text-7xl first-letter:font-bold first-letter:text-white first-letter:me-3 first-letter:float-start">{{ $announcement->content }}</p>
    <!-- Author -->
    <br><br><br>
    <p>Autor: {{ $announcement->author }}</p>

    <livewire:announcements-suggestion :announcement="$announcement" />
</x-news.layouts.app>

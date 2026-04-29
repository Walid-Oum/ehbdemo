<x-site-layout>
    <h1 class="text-2xl font-bold mb-4">Tasks</h1>

    @foreach($tasks as $task)
        <div class="p-4 border rounded mb-2">
            <h2 class="font-semibold">{{ $task->title }}</h2>
            <p>{{ $task->description }}</p>
        </div>
    @endforeach
</x-site-layout>



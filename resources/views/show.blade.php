<x-site-layout>
    <h1>{{ $task->title }}</h1>

    <p>{{ $task->description }}</p>
    <p>Due date: {{ $task->due_date }}</p>
    <p>Priority: {{ $task->priority }}</p>
{{--    <p>Completed: {{ $task->completed }}</p>--}}

    @if($task->completed)
        <p>Completed</p>
    @else
        <p>Not completed</p>
    @endif
</x-site-layout><?php

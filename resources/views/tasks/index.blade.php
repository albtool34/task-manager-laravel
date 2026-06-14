<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tasks
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('tasks.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                    Add Task
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @forelse($tasks as $task)
                    <div class="border-b py-4">
                        <h3 class="text-lg font-bold">{{ $task->title }}</h3>
                        <p>{{ $task->description }}</p>
                        <p class="text-sm text-gray-600">Status: {{ $task->status }}</p>
                        <p class="text-sm text-gray-600">Due Date: {{ $task->due_date ?? 'N/A' }}</p>

                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p>No tasks found.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
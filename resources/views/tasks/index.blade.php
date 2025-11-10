<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl bg-blue-600 text-black px-4 py-2 leading-tight">
            Task Manager
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <form method="POST" action="{{ route('tasks.store') }}" class="mb-6 flex gap-2">
            @csrf
            <input type="text" name="title" placeholder="Enter task..." class="border p-2 flex-1">
            <button class="bg-blue-600 text-black px-4 py-2">Add</button>
        </form>

        <ul>
            @foreach ($tasks as $task)
                <li class="flex justify-between items-center border-b py-2">
                    <form action="{{ route('tasks.update', $task) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="checkbox" name="completed" onchange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}>
                        <span class="{{ $task->completed ? 'line-through text-gray-500' : '' }}">
                            {{ $task->title }}
                        </span>
                    </form>
                    
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>

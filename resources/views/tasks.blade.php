<x-app-layout>
<div class="p-6">

<form method="POST" action="/tasks">
    @csrf
    <input type="text" name="title" placeholder="Task name" class="border p-2">
    <button class="bg-blue-500 text-black p-2">Add Task</button>
</form>

<ul class="mt-4">
@foreach ($tasks as $task)
    <li>{{ $task->title }}</li>
@endforeach
</ul>

</div>
</x-app-layout>

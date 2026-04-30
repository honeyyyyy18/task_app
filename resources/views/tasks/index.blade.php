<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-10">

<div class="max-w-lg mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-indigo-700">📝 Task Manager</h1>
            <p class="text-gray-500 mt-1">Welcome, {{ auth()->user()->name }}! 👋</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                Logout
            </button>
        </form>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-indigo-600">{{ $tasks->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">Total</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-green-500">{{ $tasks->where('is_done', true)->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">Done</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-yellow-500">{{ $tasks->where('is_done', false)->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">Pending</p>
        </div>
    </div>

    <!-- Add Task Form -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <form method="POST" action="/tasks" class="flex gap-3">
            @csrf
            <input
                type="text"
                name="title"
                placeholder="What needs to be done?"
                required
                class="flex-1 border border-gray-300 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
            >
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
                + Add
            </button>
        </form>
    </div>

    <!-- Task List -->
    <div class="bg-white rounded-2xl shadow-md p-6">

        @if($tasks->isEmpty())
            <div class="text-center text-gray-400 py-10">
                <p class="text-5xl mb-3">🎉</p>
                <p class="text-lg font-medium">No tasks yet!</p>
                <p class="text-sm">Add something above to get started.</p>
            </div>
        @else
            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-4">Your Tasks</h2>
            <ul class="space-y-3">
                @foreach($tasks as $task)
                    <li class="flex items-center justify-between p-3 rounded-xl border {{ $task->is_done ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">

                        <!-- Toggle -->
                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-xl mr-3" title="Toggle">
                                {{ $task->is_done ? '✅' : '⬜' }}
                            </button>
                        </form>

                        <!-- Title -->
                        <span class="flex-1 text-sm font-medium {{ $task->is_done ? 'line-through text-gray-400' : 'text-gray-700' }}">
                            {{ $task->title }}
                        </span>

                        <!-- Delete -->
                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 text-sm ml-3 transition" title="Delete">
                                🗑️
                            </button>
                        </form>

                    </li>
                @endforeach
            </ul>
        @endif

    </div>

</div>

</body>
</html>
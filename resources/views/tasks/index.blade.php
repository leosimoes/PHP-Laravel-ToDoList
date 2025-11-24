<x-layout-tasks>
    <x-header/>

    <main class="mx-auto max-w-3xl w-full p-6 flex-1">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Tarefas</h1>
            @auth
                <a href="{{ route('tasks.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Nova Tarefa</a>
            @endauth
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif

        <div class="space-y-4">
            @forelse ($tasks as $task)
                <div class="bg-white shadow rounded p-4 flex items-start justify-between border border-gray-300">
                    <div class="pr-4">
                        <a class="text-blue-700 hover:underline text-lg font-medium" href="{{ route('tasks.show', $task) }}">{{ $task->name }}</a>
                        <div class="mt-2 text-sm text-gray-600 space-x-2">
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs {{ strtolower($task->status) === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' }}">• {{ strtolower($task->status) === 'open' ? 'Aberta' : (strtolower($task->status) === 'close' ? 'fechada' : ucfirst($task->status)) }}</span>
                            <span>• Autor: {{ $task->author?->name ?? '—' }}</span>
                            <span>• Responsável: {{ $task->assignee?->name ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 whitespace-nowrap">
                        <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:underline">Ver</a>
                        @can('update', $task)
                            <a href="{{ route('tasks.edit', $task) }}" class="text-yellow-700 hover:underline">Editar</a>
                        @endcan
                        @can('delete', $task)
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline">Excluir</button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="bg-white shadow rounded p-6 text-center text-gray-500">No tasks found.</div>
            @endforelse
        </div>

        <div class="mt-4">{{ $tasks->links() }}</div>
    </main>
    <x-footer/>
</x-layout-tasks>

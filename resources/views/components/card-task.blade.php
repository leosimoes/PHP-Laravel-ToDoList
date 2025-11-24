<main class="mx-auto max-w-2xl w-full p-6 flex-1">
    <div class="mx-auto max-w-xl w-full bg-white border border-gray-200 shadow-sm rounded-lg p-6">
        @if (session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">{{ session('status') }}</div>
        @endif

        @php
            $isOpen = strtolower($task->status) === 'open';
            $statusLabel = $isOpen ? 'aberta' : 'fechada';
        @endphp

        <div class="flex items-start justify-between mb-4">
            <h1 class="text-3xl font-bold pr-4 break-words">{{ $task->name }}</h1>
            <span class="inline-flex items-center h-7 px-3 rounded text-sm font-medium whitespace-nowrap {{ $isOpen ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                    {{ ucfirst($statusLabel) }}
                </span>
        </div>
        <hr class="my-4"/>

        <div class="space-y-2 text-sm text-gray-700">
            <p><span class="font-semibold text-gray-900">Autor:</span> {{ $task->author?->name ?? '—' }}</p>
            <p><span class="font-semibold text-gray-900">Responsável:</span> {{ $task->assignee?->name ?? '—' }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3 text-sm text-gray-600">
            <p><span class="font-semibold text-gray-900">Data de criação:</span> {{ $task->created_at?->format('d/m/Y - H:i') }}</p>
            <p><span class="font-semibold text-gray-900">Data de atualização:</span> {{ $task->updated_at?->format('d/m/Y - H:i') }}</p>
        </div>

        <div class="mt-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Descrição</h2>
            <div class="prose max-w-none text-gray-800">
                {!! nl2br(e($task->description)) !!}
            </div>
        </div>

        <hr class="my-4"/>
        <div class="mt-2">
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="flex items-center gap-3 flex-wrap" onsubmit="return confirm('Excluir esta tarefa?')">
                @csrf
                @method('DELETE')

                <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300">Voltar</a>

                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Editar</a>
                @endcan

                @can('delete', $task)
                    <button type="submit"
                            title="Excluir"
                            aria-label="Excluir tarefa"
                            class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 border border-red-700 font-semibold tracking-wide shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Excluir
                    </button>
                @endcan
            </form>
        </div>
    </div>
</main>

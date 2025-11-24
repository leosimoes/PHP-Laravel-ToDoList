<x-layout-tasks>
    <x-header/>

    <main class="mx-auto max-w-2xl w-full p-6 flex-1">
        <div class="mx-auto max-w-xl w-full bg-white border border-gray-200 shadow rounded p-6">
            @if (session('status'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
            @endif

            <div class="flex items-start justify-between mb-4 text-3xl font-bold">
                <h1 class="text-2xl font-bold">{{ $task->name }}</h1>
            </div>
                <hr/>
            @php
                $isOpen = strtolower($task->status) === 'open';
                $statusLabel = $isOpen ? 'aberta' : 'fechada';
            @endphp
            <p class="mb-2"><span class="font-semibold">Status:</span> {{ $statusLabel }}</p>
            <p class="mb-2"><span class="font-semibold">Autor:</span> {{ $task->author?->name ?? '—' }}</p>
            <p class="mb-2"><span class="font-semibold">Responsável:</span> {{ $task->assignee?->name ?? '—' }}</p>

            <div>
                <p class="mb-2"><span class="font-semibold">Data de criação:</span> {{ $task->created_at?->format('d/m/Y - H:i') }}</p>
                <p class="mb-2"><span class="font-semibold">Data de atualização:</span> {{ $task->updated_at?->format('d/m/Y - H:i') }}</p>
            </div>

            <div class="prose max-w-none mb-2">
                <p><span class="font-semibold">Descrição:</span>
                <span>
                    {!! nl2br(e($task->description)) !!}
                </span>
                </p>
            </div>
            <hr/>
            <div class="mt-1">
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="flex items-center gap-3 flex-wrap" onsubmit="return confirm('Excluir esta tarefa?')">
                    @csrf
                    @method('DELETE')

                    <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded">Voltar</a>

                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center justify-center px-4 py-2 rounded">Editar</a>
                    @endcan

                    @can('delete', $task)
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded">Excluir</button>
                    @endcan
                </form>
            </div>
        </div>
    </main>
    <x-footer/>
</x-layout-tasks>

<x-layout-tasks>
    <x-header/>

    <main class="mx-auto max-w-xl w-full p-6 flex-1 bg-white border border-gray-200 shadow rounded">
        <h1 class="text-3xl font-bold mb-4">Editar tarefa</h1>
        <hr/>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-900">Nome</label>
                <input type="text" name="name" value="{{ old('name', $task->name) }}" required class="mt-1 block w-full rounded border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500" />
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-900">Responsável</label>
                <select name="assignee_id" class="mt-1 block w-full rounded border-gray-300 px-3 py-2 bg-white text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Ninguém</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string)old('assignee_id', (string)$task->assignee_id) === (string)$user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-900">Status</label>
                <select name="status"
                        class="mt-1 block w-full rounded border-gray-300 px-3 py-2 bg-white text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    @php
                        $labels = [
                            'open' => 'aberta',
                            'closed' => 'fechada',
                        ];
                    @endphp

                    @foreach ($labels as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $task->status) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-900">Descrição</label>
                <textarea name="description" rows="5" class="mt-1 block w-full rounded border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $task->description) }}</textarea>
            </div>

            <hr/>
            <div class="flex items-center justify-end gap-3 mt-6">
                <a href="{{ route('tasks.show', $task) }}" class="px-4 py-2 rounded border border-gray-300">Voltar</a>
                <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Atualizar</button>
            </div>
        </form>
    </main>
    <x-footer/>
</x-layout-tasks>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Categorias</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 md:p-10">

    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Categorias</h1>
            <div class="flex gap-2">
                <a href="{{ route('produtos.index') }}" class="text-gray-600 hover:text-gray-800 py-2 px-4 font-medium">Produtos</a>
                <button onclick="openModal('create')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                    + Nova Categoria
                </button>
             </div>
        </div>

        @if(session('success'))
            <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 transition-opacity duration-500">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm">ID</th>
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm">Descrição</th>
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm">Status</th>
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($categorias as $categoria)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $categoria->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $categoria->descricao }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $categoria->status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $categoria->status ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <button 
                                onclick="openModal('edit', {{ json_encode($categoria) }})"
                                class="text-blue-600 hover:text-blue-900 mr-3">Editar</button>
                            
                            <button 
                                onclick="openDeleteModal({{ $categoria->id }}, '{{ $categoria->descricao }}')"
                                class="text-red-600 hover:text-red-900">Excluir</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Nenhuma categoria encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-categoria" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
            <h3 id="modal-title" class="text-lg font-bold mb-4 border-b pb-2">Cadastrar Categoria</h3>
            
            <form id="form-categoria" action="{{ route('categorias.store') }}" method="POST">
                @csrf
                <div id="method-field"></div> <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <input type="text" name="descricao" id="input-descricao" required class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="select-status" class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-categoria')" class="text-gray-600 hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md font-bold shadow">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-delete" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm p-6">
            <h3 class="text-lg font-bold mb-2 text-red-600">Confirmar Exclusão</h3>
            <p class="text-gray-600 mb-6">Deseja realmente excluir a categoria <span id="delete-item-name" class="font-bold"></span>?</p>
            
            <form id="form-delete" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-delete')" class="text-gray-600 font-medium">Cancelar</button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md font-bold shadow">Excluir</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 1. Timer para desaparecer a mensagem de sucesso
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500); // Remove do DOM após o fade
            }, 3000); // 3 segundos
        }

        // 2. Lógica do Modal de Cadastro/Edição
        function openModal(mode, data = null) {
            const modal = document.getElementById('modal-categoria');
            const form = document.getElementById('form-categoria');
            const title = document.getElementById('modal-title');
            const methodField = document.getElementById('method-field');
            
            if (mode === 'edit') {
                title.innerText = 'Editar Categoria';
                form.action = `/categorias/${data.id}`;
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                document.getElementById('input-descricao').value = data.descricao;
                document.getElementById('select-status').value = data.status;
            } else {
                title.innerText = 'Cadastrar Categoria';
                form.action = "{{ route('categorias.store') }}";
                methodField.innerHTML = '';
                form.reset();
            }
            modal.classList.remove('hidden');
        }

        // 3. Lógica do Modal de Exclusão
        function openDeleteModal(id, name) {
            const modal = document.getElementById('modal-delete');
            const form = document.getElementById('form-delete');
            document.getElementById('delete-item-name').innerText = name;
            form.action = `/categorias/${id}`;
            modal.classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
</body>
</html>
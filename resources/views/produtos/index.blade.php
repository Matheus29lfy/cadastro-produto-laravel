<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Produtos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 md:p-10">

    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Produtos</h1>
            <div class="flex gap-2">
                <a href="{{ route('categorias.index') }}" class="text-gray-600 hover:text-gray-800 py-2 px-4 font-medium">Categorias</a>
                <button onclick="openModal('create')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                    + Novo Produto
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
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm">Categoria</th>
                        <th class="px-6 py-3 text-gray-600 font-semibold text-sm text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($produtos as $produto)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $produto->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $produto->descricao }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                                {{ $produto->categoria->descricao }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <button onclick="openModal('edit', {{ json_encode($produto) }})" class="text-blue-600 hover:underline mr-3">Editar</button>
                            <button onclick="openDeleteModal({{ $produto->id }}, '{{ $produto->descricao }}')" class="text-red-600 hover:underline">Excluir</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-500">Nenhum produto encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-produto" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
            <h3 id="modal-title" class="text-lg font-bold mb-4 border-b pb-2">Cadastrar Produto</h3>
            
            <form id="form-produto" action="{{ route('produtos.store') }}" method="POST">
                @csrf
                <div id="method-field"></div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <input type="text" name="descricao" id="input-descricao" required class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                    <select name="categoria_id" id="select-categoria" required class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                        <option value="">Selecione uma categoria</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->descricao }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-produto')" class="text-gray-600 font-medium">Cancelar</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md font-bold shadow">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-delete" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm p-6">
            <h3 class="text-lg font-bold mb-2 text-red-600">Confirmar Exclusão</h3>
            <p class="text-gray-600 mb-6 text-sm">Tem certeza que deseja remover o produto <span id="delete-name" class="font-bold"></span>?</p>
            <form id="form-delete" method="POST">
                @csrf @method('DELETE')
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-delete')" class="text-gray-600 font-medium">Cancelar</button>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md font-bold">Excluir</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Timer de Sucesso
        const alert = document.getElementById('success-alert');
        if (alert) setTimeout(() => { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 500); }, 3000);

        function openModal(mode, data = null) {
            const modal = document.getElementById('modal-produto');
            const form = document.getElementById('form-produto');
            const title = document.getElementById('modal-title');
            const methodField = document.getElementById('method-field');

            if (mode === 'edit') {
                title.innerText = 'Editar Produto';
                form.action = `/produtos/${data.id}`;
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                document.getElementById('input-descricao').value = data.descricao;
                document.getElementById('select-categoria').value = data.categoria_id;
            } else {
                title.innerText = 'Cadastrar Produto';
                form.action = "{{ route('produtos.store') }}";
                methodField.innerHTML = '';
                form.reset();
            }
            modal.classList.remove('hidden');
        }

        function openDeleteModal(id, name) {
            document.getElementById('delete-name').innerText = name;
            document.getElementById('form-delete').action = `/produtos/${id}`;
            document.getElementById('modal-delete').classList.remove('hidden');
        }

        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    </script>
</body>
</html>
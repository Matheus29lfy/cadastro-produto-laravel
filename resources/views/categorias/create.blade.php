<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Categoria</title>
    <style>
        .error { color: red; font-size: 0.8em; }
        .success { color: green; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Nova Categoria</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Descrição:</label><br>
            <input type="text" name="descricao" value="{{ old('descricao') }}">
            @error('descricao')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Status:</label><br>
            <select name="status">
                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Ativo</option>
                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inativo</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Salvar Categoria</button>
        <a href="{{ route('categorias.index') }}">Voltar</a>
    </form>
</body>
</html>
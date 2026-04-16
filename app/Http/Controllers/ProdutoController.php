<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProdutoRequest;

class ProdutoController extends Controller
{
    public function index()
    {
        // Eager Loading para carregar o nome da categoria sem múltiplas queries
        $produtos = Produto::with('categoria')->orderBy('created_at', 'desc')->get();
        
        // Buscar apenas categorias ativas para o cadastro de novos produtos
        $categorias = Categoria::where('status', true)->get();

        return view('produtos.index', compact('produtos', 'categorias'));
    }

    public function store(StoreProdutoRequest $request)
    {
        Produto::create($request->validated());
        return redirect()->route('produtos.index')->with('success', 'Produto criado com sucesso!');
    }

    public function update(StoreProdutoRequest $request, Produto $produto)
    {
        $produto->update($request->validated());
        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto excluído com sucesso!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Lista todas as categorias.
     */
    public function index()
    {
        $categorias = Categoria::orderBy('created_at', 'desc')->get();
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Salva uma nova categoria (POST).
     */
    public function store(StoreCategoriaRequest $request)
    {
        // O Laravel já validou os dados via StoreCategoriaRequest
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria cadastrada com sucesso!');
    }

    /**
     * Atualiza uma categoria existente (PUT/PATCH).
     */
    public function update(StoreCategoriaRequest $request, Categoria $categoria)
    {
        // Usamos o Route Model Binding (Categoria $categoria) para facilitar
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remove uma categoria (DELETE).
     */
    public function destroy(Categoria $categoria)
    {
        try {
            $categoria->delete();
            return redirect()->route('categorias.index')
                ->with('success', 'Categoria excluída com sucesso!');
        } catch (\Exception $e) {
            // Caso haja produtos vinculados e exista restrição de integridade
            return redirect()->route('categorias.index')
                ->with('error', 'Não é possível excluir uma categoria que possui produtos vinculados.');
        }
    }
}
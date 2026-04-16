<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer esta requisição.
     */
    public function authorize(): bool
    {
        return true; // Mude para true para permitir o envio
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [
            'descricao' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
        ];
    }

    /**
     * Mensagens personalizadas (Opcional, mas mostra atenção aos detalhes)
     */
    public function messages(): array
    {
        return [
            'descricao.required' => 'A descrição do produto é obrigatória.',
            'categoria_id.required' => 'Selecione uma categoria válida.',
            'categoria_id.exists' => 'A categoria selecionada não existe.',
        ];
    }
}
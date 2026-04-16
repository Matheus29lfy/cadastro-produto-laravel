<?
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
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
    public function rules(): array {
        return [
            'descricao' => 'required|string|max:255',
            'status' => 'boolean'
        ];
    }
}

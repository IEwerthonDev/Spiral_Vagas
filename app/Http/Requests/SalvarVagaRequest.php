<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalvarVagaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('descricao') && $this->has('descricao_html')) {
            $this->merge(['descricao' => $this->input('descricao_html')]);
        }
    }

    public function rules(): array
    {
        return [
            'nome_vaga' => ['required', 'string', 'max:120'],
            'pais' => ['required', 'string', 'max:60'],
            'cidade' => ['required', 'string', 'max:80'],
            'estado' => ['required', 'string', 'max:60'],
            'departamento' => ['required', 'string', 'max:80'],
            'tipo_emprego' => ['required', 'string', 'max:40'],
            'descricao' => ['required', 'string', 'max:20000'],
        ];
    }
}

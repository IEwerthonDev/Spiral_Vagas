<?php

namespace App\Models;

use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaga extends Model
{
    use HasFactory;

    protected $fillable = ['nome_vaga', 'pais', 'cidade', 'estado', 'departamento', 'tipo_emprego', 'descricao_html', 'descricao_formatada'];

    public function definirDescricao(string $html): void
    {
        $this->descricao_html = HtmlSanitizer::clean($html);
        $this->descricao_formatada = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($this->descricao_html))));
    }
}

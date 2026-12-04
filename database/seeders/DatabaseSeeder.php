<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vaga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'rh@spiral.test'], ['name' => 'RH Spiral', 'password' => Hash::make('password')])
            ->forceFill(['email_verified_at' => now()])
            ->save();

        if (Vaga::count() > 0) {
            return;
        }

        $vagas = [
            ['Desenvolvedor(a) Backend PHP', 'Brasil', 'São Paulo', 'SP', 'Tecnologia', 'CLT', '<p>Vai cuidar das APIs em Laravel que atendem os nossos apps.</p><ul><li>PHP 8 e Laravel</li><li>MySQL e Redis</li><li>Testes automatizados</li></ul>'],
            ['Desenvolvedor(a) Front-end Vue', 'Brasil', 'Remoto', 'BR', 'Tecnologia', 'PJ', '<p>Telas do painel em Vue e Tailwind, com foco em acessibilidade.</p>'],
            ['Analista de Dados', 'Brasil', 'Guarulhos', 'SP', 'Dados', 'CLT', '<p>Monta os painéis de métricas de produto e ajuda o time a decidir com números.</p>'],
            ['Estágio em Suporte', 'Brasil', 'São Paulo', 'SP', 'Atendimento', 'Estágio', '<p>Primeiro contato com os clientes e com o nosso sistema por dentro.</p>'],
        ];

        foreach ($vagas as $i => [$nome, $pais, $cidade, $estado, $dep, $tipo, $descricao]) {
            $vaga = new Vaga(['nome_vaga' => $nome, 'pais' => $pais, 'cidade' => $cidade, 'estado' => $estado, 'departamento' => $dep, 'tipo_emprego' => $tipo]);
            $vaga->definirDescricao($descricao);
            $vaga->created_at = now()->subDays($i * 2);
            $vaga->save();
        }
    }
}

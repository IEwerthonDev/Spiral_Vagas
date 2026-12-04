<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VagaTest extends TestCase
{
    use RefreshDatabase;

    private function dados(array $extra = []): array
    {
        return array_merge([
            'nome_vaga' => 'Backend PHP',
            'pais' => 'Brasil',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'departamento' => 'Tecnologia',
            'tipo_emprego' => 'CLT',
            'descricao' => '<p>Vaga <strong>legal</strong></p>',
        ], $extra);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_cadastra_vaga_valida(): void
    {
        $this->postJson('/api/vagas/store', $this->dados())
            ->assertCreated()
            ->assertJsonPath('vaga.descricao_formatada', 'Vaga legal');
    }

    public function test_remove_scripts_e_atributos_perigosos_da_descricao(): void
    {
        $html = '<p onclick="roubar()">Oi</p><script>alert(1)</script><a href="javascript:alert(1)">x</a><a href="https://spiral.test">site</a>';
        $this->postJson('/api/vagas/store', $this->dados(['descricao' => $html]))->assertCreated();

        $salvo = Vaga::first()->descricao_html;
        $this->assertStringNotContainsString('onclick', $salvo);
        $this->assertStringNotContainsString('<script', $salvo);
        $this->assertStringNotContainsString('javascript:', $salvo);
        $this->assertStringContainsString('href="https://spiral.test"', $salvo);
    }

    public function test_exige_campos_obrigatorios(): void
    {
        $this->postJson('/api/vagas/store', ['nome_vaga' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nome_vaga', 'cidade', 'descricao']);
    }

    public function test_edita_e_exclui_vaga(): void
    {
        $id = $this->postJson('/api/vagas/store', $this->dados())->json('vaga.id');

        $edicao = $this->dados(['nome_vaga' => 'Backend Go', 'descricao_html' => '<p>Go e Kafka</p>']);
        unset($edicao['descricao']);
        $this->postJson("/api/vagas/update/{$id}", $edicao)
            ->assertOk()
            ->assertJsonPath('vaga.nome_vaga', 'Backend Go')
            ->assertJsonPath('vaga.descricao_formatada', 'Go e Kafka');

        $this->deleteJson("/api/vagas/{$id}")->assertNoContent();
        $this->assertDatabaseCount('vagas', 0);
        $this->deleteJson("/api/vagas/{$id}")->assertNotFound();
    }
}

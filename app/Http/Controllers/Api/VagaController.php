<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SalvarVagaRequest;
use App\Models\Vaga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VagaController extends Controller
{
    public function resgatarVagas(): JsonResponse
    {
        return response()->json(['vagas' => Vaga::latest()->get()], Response::HTTP_OK);
    }

    public function resgatarVaga(Request $request): JsonResponse
    {
        $vaga = Vaga::findOrFail($request->session()->get('vagaId'));

        return response()->json(['vaga' => $vaga], Response::HTTP_OK);
    }

    public function store(SalvarVagaRequest $request): JsonResponse
    {
        $vaga = $this->preencher(new Vaga(), $request);

        return response()->json(['vaga' => $vaga], Response::HTTP_CREATED);
    }

    public function update(Vaga $vaga, SalvarVagaRequest $request): JsonResponse
    {
        return response()->json(['vaga' => $this->preencher($vaga, $request)], Response::HTTP_OK);
    }

    public function destroy(Vaga $vaga): JsonResponse
    {
        $vaga->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    private function preencher(Vaga $vaga, SalvarVagaRequest $request): Vaga
    {
        $dados = $request->validated();
        $vaga->fill(collect($dados)->except('descricao')->all());
        $vaga->definirDescricao($dados['descricao']);
        $vaga->save();

        return $vaga;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Feriado;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class FeriadoController extends Controller
{
    // Lista os feriados do ano corrente, para a página de gestão.
    public function index(Request $request)
    {
        $ano = (int) ($request->query('ano') ?? Carbon::now()->year);

        $feriados = Feriado::whereYear('data_inicio', $ano)
            ->orWhere(function ($q) use ($ano) {
                $q->whereNotNull('data_fim')->whereYear('data_fim', $ano);
            })
            ->orderBy('data_inicio')
            ->get();

        // Dados para o calendário anual (12 meses)
        $feriadosCalendario = $this->feriadosDoAnoAgrupado($ano);

        return view('feriados.index', compact('feriados', 'ano', 'feriadosCalendario'));
    }

    // Cadastra um novo feriado (Nacional ou Internacional) que pode durar um ou vários dias.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'tipo' => 'required|in:Nacional,Internacional',
            'descricao' => 'nullable|string',
        ]);

        // Se não informou data_fim, trata como feriado de um único dia
        if (empty($validated['data_fim'])) {
            $validated['data_fim'] = null;
        }

        Feriado::create($validated);

        return back()->with('sucesso', 'Feriado cadastrado com sucesso.');
    }

    // Atualiza um feriado existente.
    public function update(Request $request, Feriado $feriado)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'tipo' => 'required|in:Nacional,Internacional',
            'descricao' => 'nullable|string',
        ]);

        if (empty($validated['data_fim'])) {
            $validated['data_fim'] = null;
        }

        $feriado->update($validated);

        return back()->with('sucesso', 'Feriado atualizado com sucesso.');
    }

    // Remove um feriado.
    public function destroy(Feriado $feriado)
    {
        $feriado->delete();

        return back()->with('sucesso', 'Feriado removido com sucesso.');
    }

    /**
     * Retorna os feriados de um mês específico, expandidos dia a dia.
     *
     * @return \Illuminate\Support\Collection chaveada pelo número do dia (1..31)
     * Exemplo: [5 => [Feriado, ...], 6 => [Feriado, ...], 25 => [Feriado]]
     */
    public function feriadosDoMes(int $ano, int $mes): \Illuminate\Support\Collection
    {
        return Feriado::doMes($ano, $mes);
    }

    /**
     * Retorna os feriados do ano inteiro, expandidos dia a dia e agrupados por mês e dia.
     *
     * @return array Exemplo: [1 => [5 => [Feriado], 6 => [Feriado]], 12 => [25 => [Feriado]]]
     */
    public function feriadosDoAnoAgrupado(int $ano): array
    {
        $feriados = Feriado::doAno($ano)->get();
        $resultado = [];

        foreach ($feriados as $f) {
            $inicio = $f->data_inicio;
            $fim = $f->data_fim ?: $f->data_inicio;

            $period = CarbonPeriod::create($inicio, $fim);
            foreach ($period as $dia) {
                if ($dia->year !== $ano) {
                    continue;
                }
                $mes = (int) $dia->month;
                $diaNum = (int) $dia->day;
                if (!isset($resultado[$mes])) {
                    $resultado[$mes] = [];
                }
                if (!isset($resultado[$mes][$diaNum])) {
                    $resultado[$mes][$diaNum] = collect();
                }
                $resultado[$mes][$diaNum]->push($f);
            }
        }

        return $resultado;
    }
}

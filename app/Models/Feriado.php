<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attributes;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class Feriado extends Model
{
    protected $fillable = [
        'nome',
        'data_inicio',
        'data_fim',
        'tipo',
        'descricao',
    ];

    protected function casts(): array
    {
        return [
            'data_inicio' => 'date',
            'data_fim' => 'date',
        ];
    }

    /**
     * Retorna a cor visual conforme o tipo de feriado.
     * Nacional  -> laranja (#ea580c)
     * Internacional -> roxo (#7c3aed)
     */
    public function corTipo(): string
    {
        return $this->tipo === 'Nacional' ? '#ea580c' : '#7c3aed';
    }

    /**
     * Se o feriado dura apenas um dia (sem data_fim ou igual ao início).
     */
    public function ehDiaUnico(): bool
    {
        return is_null($this->data_fim) || $this->data_inicio->eq($this->data_fim);
    }

    /**
     * Monta um array agrupado por dia do mês corrente, pronto para a view.
     * Expande feriados de múltiplos dias dia a dia.
     * Exemplo: [5 => [Feriado, ...], 6 => [Feriado, ...], 25 => [Feriado]]
     */
    public function scopeDoMes($query, int $ano, int $mes)
    {
        return $query->doAno($ano)->whereMonth('data_inicio', $mes)->get();
    }

    /**
     * Feriados que tocam o ano informado (início ou fim dentro do ano).
     */
    public function scopeDoAno($query, int $ano)
    {
        return $query->where(function ($q) use ($ano) {
            $q->whereYear('data_inicio', $ano)
                ->orWhere(function ($q2) use ($ano) {
                    $q2->whereNotNull('data_fim')->whereYear('data_fim', $ano);
                });
        })->orderBy('data_inicio');
    }
}

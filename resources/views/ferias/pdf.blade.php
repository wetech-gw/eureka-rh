<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Férias - {{ $ano }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #222; margin: 0; padding: 0; }
        .page { padding: 18mm 16mm; }
        .header { border-bottom: 2.5px solid #0d9488; padding-bottom: 8px; margin-bottom: 14px; display: flex; align-items: center; gap: 12px; }
        .logo { width: 42px; height: 42px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
        .empresa-bloco { flex: 1; }
        .empresa-bloco .empresa { font-size: 16px; font-weight: 800; color: #0d9488; letter-spacing: 0.5px; margin: 0; }
        .empresa-bloco .sub { font-size: 10px; color: #555; margin: 2px 0 0 0; }
        .title { font-size: 15px; font-weight: 700; text-align: center; margin: 6px 0 2px 0; color: #111; }
        .subtitle { font-size: 10px; text-align: center; color: #666; margin: 0 0 12px 0; }
        .meta { display: flex; gap: 16px; margin-bottom: 12px; font-size: 10px; }
        .meta b { color: #0d9488; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 0.6px solid #c3c3c3; padding: 4px 6px; text-align: left; font-size: 9.5px; vertical-align: top; }
        thead { background: #0d9488; color: #fff; }
        thead th { font-size: 9px; text-transform: uppercase; letter-spacing: 0.3px; }
        tbody tr:nth-child(even) { background: #f4fdfc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: 700; }
        .resumo { background: #f1f3f5; border: 0.6px solid #c3c3c3; padding: 8px 10px; margin-bottom: 12px; border-radius: 4px; }
        .resumo .linha { display: flex; gap: 24px; font-size: 10px; margin-bottom: 3px; }
        .resumo .linha b { color: #0d9488; }
        .regras { margin-bottom: 12px; }
        .regras .titulo { font-size: 11px; font-weight: 700; color: #0d9488; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.3px; }
        .regras ol { margin: 0; padding-left: 18px; }
        .regras li { font-size: 9.5px; color: #333; margin-bottom: 3px; line-height: 1.4; }
        .vazio { text-align: center; color: #777; padding: 20px; font-size: 11px; }
        .assinatura { margin-top: 22px; font-size: 9.5px; color: #555; }
        .assinatura p { margin: 2px 0; }
        @page { margin: 12mm 10mm 14mm 10mm; }
        @page :first { margin-top: 10mm; }
        .rodape { position: fixed; bottom: 8mm; left: 10mm; right: 10mm; font-size: 8px; color: #888; border-top: 0.6px solid #ddd; padding-top: 3px; text-align: center; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <img src="{{ public_path('eureka.jpeg') }}" class="logo" alt="EUREKA">
            <div class="empresa-bloco">
                <p class="sub">Eureka Consulting &middot; Gestão de Recursos Humanos</p>
            </div>
        </div>

        <p class="title">Relatório de Férias - Ano {{ $ano }}</p>
        <p class="subtitle">Colaboradores em férias anuais aprovadas &middot; Emitido em {{ \Carbon\Carbon::now()->format('d/m/Y \á\s H:i') }}</p>

        <div class="meta">
            <span><b>Ano:</b> {{ $ano }}</span>
            <span><b>Funcionários:</b> {{ $totalFuncionarios }}</span>
            <span><b>Total de dias gozados:</b> {{ $totalDias }}</span>
            <span class="text-right"><b>Subsídio total:</b> {{ number_format($totalSubsidio, 0, ',', '.') }} XOF</span>
        </div>

        <div class="resumo">
            <div class="linha"><b>Período:</b> 01/01/{{ $ano }} a 31/12/{{ $ano }}</div>
            <div class="linha"><b>Tipo:</b> Férias anuais (Aprovado)</div>
        </div>

        <div class="regras">
            <div class="titulo">Regras aplicadas</div>
            <ol>
                <li>Período mínimo de <b>6 meses</b> de contrato para gozo de férias.</li>
                <li>Atribuição de <b>2 dias de férias por mês</b> de contrato.</li>
                <li>Apenas os <b>dias úteis (segunda a sexta-feira)</b> contam como dias de gozo.</li>
                <li>O <b>subsídio de férias</b> é devido apenas para férias anuais com estado <b>Aprovado</b>.</li>
            </ol>
        </div>

        @if($registos->isEmpty())
            <div class="vazio">Não existem colaboradores com férias anuais aprovadas no ano {{ $ano }}.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width:26%">Funcionário</th>
                        <th style="width:14%">Cargo</th>
                        <th style="width:11%">Início</th>
                        <th style="width:11%">Fim</th>
                        <th class="text-center" style="width:7%">Dias</th>
                        <th class="text-right" style="width:12%">Subsídio Total</th>
                        <th class="text-right" style="width:11%">Levantado</th>
                        <th class="text-right" style="width:9%">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registos as $r)
                        <tr>
                            <td class="fw-bold">{{ $r->nome }}</td>
                            <td>{{ $r->cargo ?? '—' }}</td>
                            <td>{{ $r->data_inicio_f }}</td>
                            <td>{{ $r->data_fim_f }}</td>
                            <td class="text-center">{{ (int) $r->dias }}</td>
                            <td class="text-right">{{ number_format($r->valor_total_subsidio, 0, ',', '.') }} XOF</td>
                            <td class="text-right">{{ number_format($r->valor_subsidio_ferias, 0, ',', '.') }} XOF</td>
                            <td class="text-right">{{ number_format($r->saldo_subsidio, 0, ',', '.') }} XOF</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="assinatura">
            <p><b>Responsável de RH:</b> {{ auth()->user()->name ?? '—' }} ({{ auth()->user()->role ?? '—' }})</p>
            <p>Documento gerado pelo sistema Eureka RH.</p>
        </div>
    </div>
    <div class="rodape">Eureka RH &middot; Relatório de Férias {{ $ano }} &middot; {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
</body>
</html>

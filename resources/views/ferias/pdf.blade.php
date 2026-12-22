<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Férias - {{ $ano }}</title>
    <style>
        @page {
            size: A4;
            margin: 14mm 14mm 16mm 14mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #1f2937;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        .sheet { width: 100%; }

        /* Cabeçalho */
        .header {
            border-bottom: 3px solid #0d9488;
            margin-bottom: 14px;
            padding-bottom: 10px;
            background: #f0fdfa;
            border-radius: 6px;
            padding: 12px 14px;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .header td { border: none; padding: 0; vertical-align: middle; }
        .header .logo-col { width: 60px; text-align: center; }
        .header .logo-col img { width: 48px; height: 48px; }
        .header .left-col { width: calc(100% - 60px - 40%); padding-left: 10px; }
        .header .right-col { width: 40%; text-align: right; }
        .header h1 {
            margin: 0;
            font-size: 15px;
            color: #0d9488;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 800;
        }
        .header .sub {
            margin: 2px 0 0 0;
            font-size: 8px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .header .emitido {
            font-size: 7.5px;
            color: #6b7280;
            margin-top: 4px;
            display: block;
        }

        /* Linha de resumo - 4 colunas em uma linha, lado esquerdo */
        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .meta td {
            border: 1px solid #e5e7eb;
            width: 25%;
            padding: 6px 4px;
            background: #f9fafb;
            text-align: center;
            vertical-align: middle;
        }
        .meta td:first-child { border-left: 4px solid #0d9488; border-radius: 6px 0 0 6px; }
        .meta td:last-child { border-radius: 0 6px 6px 0; }
        .meta .label {
            display: block;
            font-size: 6.5px;
            font-weight: 800;
            color: #0d9488;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
        }
        .meta .valor {
            display: block;
            font-size: 9px;
            font-weight: 700;
            color: #111827;
        }
        .meta .valor .destaque { color: #0d9488; }

        /* Período e tipo */
        .periodo {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #f9fafb;
        }
        .periodo td { border: none; padding: 4px 10px; vertical-align: top; }
        .periodo .titulo {
            font-size: 8px;
            font-weight: 800;
            color: #0d9488;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .periodo .linha { font-size: 9px; color: #111827; }
        .periodo .linha .rotulo {
            font-weight: 700;
            color: #0d9488;
            width: 40px;
        }

        /* Regras aplicadas */
        .regras {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px dashed #0d9488;
            border-radius: 6px;
            background: #f0fdfa;
        }
        .regras td { border: none; padding: 8px 12px; vertical-align: top; }
        .regras .titulo {
            font-size: 8px;
            font-weight: 800;
            color: #0d9488;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
            border-bottom: 1px solid #0d9488;
            padding-bottom: 3px;
            display: inline-block;
        }
        .regras ol {
            margin: 0;
            padding-left: 18px;
        }
        .regras li {
            font-size: 8px;
            color: #374151;
            margin-bottom: 3px;
            line-height: 1.3;
        }
        .regras li strong { color: #0d9488; }

        /* Tabela de funcionários */
        .tabela-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }
        .tabela-wrap th {
            background: #0d9488;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 7px 10px;
            border: 1px solid #0d9488;
        }
        .tabela-wrap td {
            padding: 6px 10px;
            border-bottom: 1px solid #e5e7eb;
            color: #111827;
            vertical-align: top;
            font-size: 8.5px;
        }
        .tabela-wrap tr:last-child td { border-bottom: none; }
        .tabela-wrap tr:nth-child(even) td { background: #f4fbfa; }
        .tabela-wrap td.numero { text-align: right; }
        .tabela-wrap td.moeda { text-align: right; font-variant-numeric: tabular-nums; }
        .tabela-wrap .cargo { font-size: 8px; color: #4b5563; }

        /* Total */
        .total {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            border: 1px solid #e5e7eb;
            border-top: 2px solid #0d9488;
            border-radius: 0 0 6px 6px;
            background: #f9fafb;
        }
        .total td { border: none; padding: 8px 10px; vertical-align: top; text-align: right; }
        .total td.label-col { text-align: left; width: 40%; }
        .total .rotulo {
            display: block;
            font-size: 7px;
            font-weight: 800;
            color: #0d9488;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }
        .total .valor {
            display: block;
            font-size: 9.5px;
            font-weight: 800;
            color: #111827;
        }
        .total .valor .destaque { color: #0d9488; }

        /* Assinatura / rodapé */
        .assinatura {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        .assinatura td { border: none; padding: 0; vertical-align: top; text-align: right; }
        .assinatura .nome {
            font-weight: 800;
            color: #0d9488;
            font-size: 8.5px;
            text-align: right;
        }

        .footer {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
            font-size: 7px;
            color: #9ca3af;
            text-align: center;
        }
        .footer td { border: none; padding: 0; }

        .empty {
            width: 100%;
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-size: 10px;
            border: 2px dashed #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
        }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="sheet">
        <!-- Cabeçalho -->
        <div class="header">
            <table>
                <tr>
                    <td class="logo-col">
                        @if(file_exists(public_path('eureka.jpeg')))
                            <img src="{{ public_path('eureka.jpeg') }}" alt="Eureka Consulting">
                        @endif
                    </td>
                    <td class="left-col">
                        <h1>Relatório de Férias</h1>
                        <div class="sub">Eureka Consulting &middot; Gestão de Recursos Humanos</div>
                        @if($empresaSelecionada !== 'todos')
                            <div class="empresa-pdf" style="font-size:8px; font-weight:800; color:#0d9488; margin-top:3px; text-transform:uppercase;">{{ $empresaSelecionada }}</div>
                        @endif
                    </td>
                    <td class="right-col">
                        <span class="emitido">Colaboradores em férias anuais aprovadas &middot; Emitido em {{ now()->format('d/m/Y \á\s H:i') }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Meta / resumo (4 colunas, uma linha, lado esquerdo) -->
        <table class="meta">
            <tr>
                <td>
                    <span class="label">Ano</span>
                    <span class="valor">{{ $ano }}</span>
                </td>
                <td>
                    <span class="label">Funcionários</span>
                    <span class="valor">{{ $totalFuncionarios }}</span>
                </td>
                <td>
                    <span class="label">Total de dias gozados</span>
                    <span class="valor"><span class="destaque">{{ $totalDias }}</span> dias</span>
                </td>
                <td>
                    <span class="label">Subsídio total</span>
                    <span class="valor"><span class="destaque">{{ number_format($totalSubsidio, 0, ',', '.') }} XOF</span></span>
                </td>
            </tr>
        </table>

        <!-- Período e tipo -->
        <table class="periodo">
            <tr>
                <td>
                    <div class="titulo">Período e Tipo</div>
                    <div class="linha"><span class="rotulo">Período:</span> 01/01/{{ $ano }} a 31/12/{{ $ano }}</div>
                    <div class="linha"><span class="rotulo">Tipo:</span> Férias anuais (Aprovado)</div>
                </td>
            </tr>
        </table>

        <!-- Regras aplicadas -->
        <table class="regras">
            <tr>
                <td>
                    <div class="titulo">Regras Aplicadas</div>
                    <ol>
                        <li><strong>Período mínimo de 6 meses de contrato</strong> para gozo de férias.</li>
                        <li><strong>Atribuição de 2 dias de férias por mês de contrato</strong>.</li>
                        <li><strong>Apenas os dias úteis (segunda a sexta-feira)</strong> contam como dias de gozo.</li>
                        <li><strong>O subsídio de férias</strong> é devido apenas para férias anuais com estado Aprovado.</li>
                    </ol>
                </td>
            </tr>
        </table>

        @if($registos->isEmpty())
            <div class="empty">Nenhum colaborador em férias anuais aprovadas encontrado para o período selecionado.</div>
        @else
            <table class="tabela-wrap">
                <thead>
                    <tr>
                        <th style="width:26%">Funcionário</th>
                        <th style="width:18%">Cargo</th>
                        <th style="width:12%">Início</th>
                        <th style="width:12%">Fim</th>
                        <th style="width:8%" class="text-right">Dias</th>
                        <th style="width:14%" class="text-right">Subsídio Total</th>
                        <th style="width:12%" class="text-right">Levantado</th>
                        <th style="width:12%" class="text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registos as $r)
                        <tr>
                            <td>{{ $r->nome }}</td>
                            <td><span class="cargo">{{ $r->cargo ?? '—' }}</span></td>
                            <td>{{ $r->data_inicio_f ?? date('d/m/Y', strtotime($r->data_inicio)) }}</td>
                            <td>{{ $r->data_fim_f ?? date('d/m/Y', strtotime($r->data_fim)) }}</td>
                            <td class="numero">{{ (int) $r->dias }}</td>
                            <td class="moeda">{{ number_format($r->valor_total_subsidio ?? 0, 0, ',', '.') }} XOF</td>
                            <td class="moeda">{{ number_format($r->valor_subsidio_ferias ?? 0, 0, ',', '.') }} XOF</td>
                            <td class="moeda">{{ number_format($r->saldo_subsidio ?? 0, 0, ',', '.') }} XOF</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <table class="total">
                <tr>
                    <td class="label-col">
                        <span class="rotulo">Total Dias</span>
                        <span class="valor">{{ $totalDias }}</span>
                    </td>
                    <td>
                        <span class="rotulo">Subsídio Total</span>
                        <span class="valor"><span class="destaque">{{ number_format($totalSubsidio, 0, ',', '.') }} XOF</span></span>
                    </td>
                </tr>
            </table>

            <table class="assinatura">
                <tr>
                    <td style="text-align: right;">
                        <div class="nome">Responsável de RH: {{ Auth::user() ? Auth::user()->name : 'Sistema' }}</div>
                    </td>
                </tr>
            </table>
        @endif

        <table class="footer">
            <tr>
                <td>Documento gerado pelo sistema Eureka RH.</td>
            </tr>
        </table>
    </div>
</body>
</html>

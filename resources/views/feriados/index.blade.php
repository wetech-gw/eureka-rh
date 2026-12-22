@extends('layouts.app')

@section('content')
<div class="d-flex">

    @include('partials.sidebar')

    <main class="main-content flex-grow-1 p-5">

        <!-- Cabeçalho da página -->
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
                <h1 class="font-serif display-5 fw-normal mb-1">Calendário de Feriados</h1>
                <p class="text-accent fw-normal mb-0" style="font-size: 15px;">
                    Gestão de feriados Nacionais e Internacionais do ano {{ $ano }}
                </p>
            </div>

            <div class="d-flex gap-2">
                <form method="GET" class="d-flex align-items-center gap-2">
                    <label class="form-label mb-0 small fw-medium text-muted">Ano:</label>
                    <select name="ano" class="form-select form-control-compact" onchange="this.form.submit()" style="width:110px; font-size:12px; height:38px;">
                        @for($y = ($ano - 5); $y <= ($ano + 5); $y++)
                            <option value="{{ $y }}" {{ $y == $ano ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </form>
                <a href="{{ route('dashboard') }}" class="btn btn-light bg-white px-3 py-2 text-secondary fw-medium rounded-3" style="font-size: 13px; text-decoration: none; height: 38px; display: flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                    Voltar ao Dashboard
                </a>

                <button type="button" class="btn px-3 py-2 fw-medium rounded-3 d-flex align-items-center" style="background-color: var(--accent); color: #fff; font-size: 13px; text-decoration: none; height: 38px;" data-bs-toggle="modal" data-bs-target="#modalNovoFeriado">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span class="ms-2">+ Novo Feriado</span>
                </button>
            </div>
        </div>

        <!-- Mensagens de sucesso/erro -->
        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <strong>Houve um problema:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        @endif

        <!-- Tabela / Lista de feriados do ano -->
        <div class="card-custom shadow-sm p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fs-6 fw-bold text-dark m-0">Feriados cadastrados — {{ $ano }}</h3>
                <span class="badge bg-light text-dark border fw-medium small">
                    {{ $feriados->count() }} feriado{{ $feriados->count() !== 1 ? 's' : '' }}
                </span>
            </div>

            @if($feriados->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="text-muted small fw-bold uppercase">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th>Nome do Feriado</th>
                                <th style="width: 170px;">Período</th>
                                <th style="width: 160px;">Tipo</th>
                                <th style="width: 200px;">Descrição</th>
                                <th style="width: 140px;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feriados as $feriado)
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $feriado->nome }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $inicio = \Carbon\Carbon::parse($feriado->data_inicio);
                                            $fim = $feriado->data_fim ? \Carbon\Carbon::parse($feriado->data_fim) : null;
                                        @endphp
                                        <span class="fw-medium">{{ $inicio->format('d/m/Y') }}</span>
                                        @if($fim && !$inicio->eq($fim))
                                            <span class="text-muted small d-block mt-1">até {{ $fim->format('d/m/Y') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill fw-medium small"
                                            style="background-color: {{ $feriado->tipo === 'Nacional' ? '#fef3c7' : '#f3e5f5' }}; color: {{ $feriado->tipo === 'Nacional' ? '#ea580c' : '#7c3aed' }};">
                                            {{ $feriado->tipo }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $feriado->descricao ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-3 p-1" data-bs-toggle="modal" data-bs-target="#modalEditarFeriado{{ $feriado->id }}" title="Editar">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            </button>
                                            <form action="{{ route('feriados.destroy', $feriado->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que deseja eliminar este feriado?');" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 p-1" title="Eliminar">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                    <h5 class="fw-medium text-dark mb-2">Nenhum feriado cadastrado ainda</h5>
                    <p class="text-muted small mb-0">Comece adicionando os feriados Nacionais e Internacionais do ano.</p>
                </div>
            @endif
        </div>

        <!-- Calendário anual de feriados -->
        <div class="card-custom shadow-sm p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fs-6 fw-bold text-dark m-0">Calendário Anual — {{ $ano }}</h3>
                <a href="#" class="text-accent text-decoration-none small fw-medium">Ver lista →</a>
            </div>

            <div class="row g-3">
                @for($mes = 1; $mes <= 12; $mes++)
                    <?php
                        $mesObj = \Carbon\Carbon::create($ano, $mes, 1);
                        $nomeMesCurto = ucfirst($mesObj->locale('pt')->translatedFormat('M'));
                        $diasNoMes = $mesObj->daysInMonth;
                        $diaSemanaInicio = $mesObj->dayOfWeekIso; // 1=Seg ... 7=Dom
                        $hojeMes = \Carbon\Carbon::now()->month;
                        $hojeAno = \Carbon\Carbon::now()->year;
                        $hojeDia = \Carbon\Carbon::now()->day;
                    ?>
                    <div class="col-md-3 col-lg-2">
                        <div class="card-custom p-3 shadow-sm bg-white h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-dark m-0">{{ $nomeMesCurto }}</h6>
                                <span class="badge bg-light text-dark border fw-normal small">
                                    {{ count($feriadosCalendario[$mes] ?? []) }} feriado{{ count($feriadosCalendario[$mes] ?? []) !== 1 ? 's' : '' }}
                                </span>
                            </div>

                            <div class="d-grid text-center text-muted fw-medium mb-1" style="grid-template-columns: repeat(7, 1fr); font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.02em;">
                                <span>S</span><span>T</span><span>Q</span><span>Q</span><span>S</span><span>S</span><span>D</span>
                            </div>

                            <div class="d-grid text-center align-items-center row-gap-1 flex-grow-1" style="grid-template-columns: repeat(7, 1fr); font-size: 10.5px;">
                                @for($i = 1; $i < $diaSemanaInicio; $i++)
                                    <span></span>
                                @endfor

                                @for($dia = 1; $dia <= $diasNoMes; $dia++)
                                    @php
                                        $ehHoje = ($dia == $hojeDia && $mes == $hojeMes && $ano == $hojeAno);
                                        $feriadosDia = $feriadosCalendario[$mes][$dia] ?? collect();
                                        $temFeriado = $feriadosDia->isNotEmpty();
                                        $temNacional = $feriadosDia->contains('tipo', 'Nacional');
                                        $corFeriado = $temFeriado ? ($temNacional ? '#ea580c' : '#7c3aed') : null;
                                        $nomesFeriados = $feriadosDia->map(fn($f) => $f->nome)->implode(', ');
                                    @endphp

                                    @if($ehHoje)
                                        <span class="rounded-2 p-1 text-white fw-medium" style="background-color: var(--accent);" title="Hoje">{{ $dia }}</span>
                                    @elseif($temFeriado)
                                        <span class="rounded-2 p-1 text-white fw-bold" style="background-color: {{ $corFeriado }}; box-shadow: 0 1px 3px rgba(0,0,0,0.15);" title="{{ $nomesFeriados }}">{{ $dia }}</span>
                                    @else
                                        <span>{{ $dia }}</span>
                                    @endif
                                @endfor
                            </div>

                            <div class="mt-2 pt-2 border-top" style="font-size: 9px; color: var(--text-secondary);">
                                @if(isset($feriadosCalendario[$mes]) && count($feriadosCalendario[$mes]) > 0)
                                    @php
                                        $todosDiasMes = [];
                                        foreach ($feriadosCalendario[$mes] as $diaFer) {
                                            foreach ($diaFer as $f) {
                                                $todosDiasMes[] = $f;
                                            }
                                        }
                                        $nacionais = count(array_filter($todosDiasMes, fn($f) => $f->tipo === 'Nacional'));
                                        $internacionais = count(array_filter($todosDiasMes, fn($f) => $f->tipo === 'Internacional'));
                                    @endphp
                                    <div class="d-flex gap-1 mb-1">
                                        <span class="badge bg-light text-dark border fw-normal small" style="background-color: #fef3c7; color: #ea580c;">N {{ $nacionais }}</span>
                                        <span class="badge bg-light text-dark border fw-normal small" style="background-color: #f3e5f5; color: #7c3aed;">I {{ $internacionais }}</span>
                                    </div>
                                @else
                                    <span class="text-muted small">Sem feriados</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Legenda global do calendário anual -->
        <div class="row g-4 mb-4">
            <div class="col-lg-12">
                <div class="card-custom shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark m-0">Legenda — {{ $ano }}</h6>
                        <a href="#" class="text-accent text-decoration-none small fw-medium">Gerir feriados →</a>
                    </div>
                    <div style="display:flex; gap:24px; flex-wrap: wrap;">
                        <div style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text-secondary);">
                            <div style="width:12px; height:12px; border-radius:50%; background:#ea580c; border:1px solid #ffffff; box-shadow: 0 1px 2px rgba(0,0,0,0.1);"></div>
                            <span class="fw-medium text-dark">Feriado Nacional</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text-secondary);">
                            <div style="width:12px; height:12px; border-radius:50%; background:#7c3aed; border:1px solid #ffffff; box-shadow: 0 1px 2px rgba(0,0,0,0.1);"></div>
                            <span class="fw-medium text-dark">Feriado Internacional</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text-secondary);">
                            <div style="width:12px; height:12px; border-radius:3px; background:var(--accent);"></div>
                            <span class="fw-medium text-dark">Hoje</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- Modal: Novo Feriado -->
<div class="modal fade" id="modalNovoFeriado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm border-0">
            <form action="{{ route('feriados.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-dark">Adicionar Feriado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-muted">Nome do feriado <span class="text-danger">*</span></label>
                            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" placeholder="Ex: Dia da Liberdade" required>
                            @error('nome') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-muted">Data Início <span class="text-danger">*</span></label>
                            <input type="date" name="data_inicio" class="form-control @error('data_inicio') is-invalid @enderror" required>
                            @error('data_inicio') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-muted">Data Fim (opcional)</label>
                            <input type="date" name="data_fim" class="form-control @error('data_fim') is-invalid @enderror">
                            @error('data_fim') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            <p class="form-text text-muted small mt-1">Deixe em branco para feriado de um único dia.</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-muted">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                <option value="Nacional">Nacional</option>
                                <option value="Internacional">Internacional</option>
                            </select>
                            @error('tipo') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium small text-muted">Descrição</label>
                            <textarea name="descricao" class="form-control @error('descricao') is-invalid @enderror" rows="2" placeholder="Detalhes sobre este feriado..."></textarea>
                            @error('descricao') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light text-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn px-4 rounded-3" style="background-color: var(--accent); color: #fff;">Guardar Feriado</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modais: Editar Feriado -->
@foreach($feriados as $feriado)
    <div class="modal fade" id="modalEditarFeriado{{ $feriado->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-sm border-0">
                <form action="{{ route('feriados.update', $feriado->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold text-dark">Editar Feriado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-muted">Nome do feriado <span class="text-danger">*</span></label>
                                <input type="text" name="nome" value="{{ old('nome', $feriado->nome) }}" class="form-control @error('nome') is-invalid @enderror" required>
                                @error('nome') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-muted">Data Início <span class="text-danger">*</span></label>
                                <input type="date" name="data_inicio" value="{{ old('data_inicio', \Carbon\Carbon::parse($feriado->data_inicio)->format('Y-m-d')) }}" class="form-control @error('data_inicio') is-invalid @enderror" required>
                                @error('data_inicio') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-muted">Data Fim (opcional)</label>
                                <input type="date" name="data_fim" value="{{ old('data_fim', $feriado->data_fim ? \Carbon\Carbon::parse($feriado->data_fim)->format('Y-m-d') : '') }}" class="form-control @error('data_fim') is-invalid @enderror">
                                @error('data_fim') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                                <p class="form-text text-muted small mt-1">Deixe em branco para feriado de um único dia.</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small text-muted">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                    <option value="Nacional" {{ old('tipo', $feriado->tipo) === 'Nacional' ? 'selected' : '' }}>Nacional</option>
                                    <option value="Internacional" {{ old('tipo', $feriado->tipo) === 'Internacional' ? 'selected' : '' }}>Internacional</option>
                                </select>
                                @error('tipo') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small text-muted">Descrição</label>
                                <textarea name="descricao" class="form-control @error('descricao') is-invalid @enderror" rows="2">{{ old('descricao', $feriado->descricao) }}</textarea>
                                @error('descricao') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light text-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn px-4 rounded-3" style="background-color: var(--accent); color: #fff;">Actualizar Feriado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('scripts')
<script>
// Máscara de data não é necessária (input type="date"), mas mantém o foco no formulário
document.addEventListener('DOMContentLoaded', function () {
    var modalNovo = document.getElementById('modalNovoFeriado');
    if (modalNovo) {
        modalNovo.addEventListener('shown.bs.modal', function () {
            var input = modalNovo.querySelector('input[name="nome"]');
            if (input) input.focus();
        });
    }
});
</script>
@endpush

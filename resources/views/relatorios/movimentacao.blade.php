@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h1 class="h4 m-0">Relatório de Movimentação</h1>
      <p class="text-muted mb-0">Empréstimos e devoluções por dia no período.</p>
    </div>

    <form method="GET" action="{{ route('relatorios.movimentacao') }}" class="d-flex" style="gap:10px;">
      <div>
        <label class="form-label mb-1">Início</label>
        <input type="date" name="inicio" value="{{ $inicio }}" class="form-control">
      </div>
      <div>
        <label class="form-label mb-1">Fim</label>
        <input type="date" name="fim" value="{{ $fim }}" class="form-control">
      </div>
      <div class="d-flex align-items-end">
        <button class="btn btn-primary">Filtrar</button>
      </div>
    </form>
  </div>

  <div class="row">
    <div class="col-md-3">
      <div class="card"><div class="card-body">
        <div class="text-muted">Empréstimos no período</div>
        <div class="h3 mb-0">{{ $totalEmprestimos }}</div>
      </div></div>
    </div>

    <div class="col-md-3">
      <div class="card"><div class="card-body">
        <div class="text-muted">Devoluções no período</div>
        <div class="h3 mb-0">{{ $totalDevolucoes }}</div>
      </div></div>
    </div>

    <div class="col-md-3">
      <div class="card"><div class="card-body">
        <div class="text-muted">Média de empréstimos/dia</div>
        <div class="h3 mb-0">{{ $mediaEmpDia }}</div>
      </div></div>
    </div>

    <div class="col-md-3">
      <div class="card"><div class="card-body">
        <div class="text-muted">Pico de empréstimos (dia)</div>
        <div class="h6 mb-0">
          {{ $picoDia ? \Carbon\Carbon::parse($picoDia)->format('d/m/Y') : '-' }}
        </div>
        <div class="text-muted">Qtd: {{ $picoQtd }}</div>
      </div></div>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-header"><strong>Movimentação diária</strong></div>
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead>
          <tr>
            <th style="width:160px;">Dia</th>
            <th>Empréstimos</th>
            <th>Devoluções</th>
          </tr>
        </thead>
        <tbody>
          @foreach($linhas as $r)
            <tr>
              <td>{{ \Carbon\Carbon::parse($r['dia'])->format('d/m/Y') }}</td>
              <td>{{ $r['emprestimos'] }}</td>
              <td>{{ $r['devolucoes'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection

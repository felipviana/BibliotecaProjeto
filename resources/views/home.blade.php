@extends('layouts.admin-app')

@section('content')
<div class="container-fluid" style="margin-top:-25px;">

  <div class="d-flex align-items-center mb-2" style="gap:12px;">
    <div>
      <h1 class="h4 m-0">Dashboard</h1>
      <small class="text-muted">Seja bem vindo, {{ Auth::user()->name }} - aqui está a movimentação dos últimos 30 dias</small>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header"><strong>Empréstimos x Devoluções (por dia)</strong></div>
        <div class="card-body">
          <canvas id="graficoLinha" style="min-height: 240px; width:100%;"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header"><strong>Empréstimos (total por dia)</strong></div>
        <div class="card-body">
          <canvas id="graficoBarra" style="min-height: 240px; width:100%;"></canvas>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const labels  = @json($labels);
  const serieEmp = @json($serieEmp);
  const serieDev = @json($serieDev);

  new Chart(document.getElementById('graficoLinha'), {
    type: 'line',
    data: {
      labels,
      datasets: [
        { label: 'Empréstimos', data: serieEmp, tension: 0.3 },
        { label: 'Devoluções', data: serieDev, tension: 0.3 }
      ]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });

  new Chart(document.getElementById('graficoBarra'), {
    type: 'bar',
    data: { labels, datasets: [{ label: 'Empréstimos', data: serieEmp }] },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });
});
</script>
@endpush

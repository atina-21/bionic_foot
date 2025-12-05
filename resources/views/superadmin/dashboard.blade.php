@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<section class="dashboard">
  <h2>Dashboard — Superadmin</h2>

  <div class="cards">
    <div class="card">
      <h3>Total Dosen</h3>
      <p class="big">{{ $totalDosen ?? '—' }}</p>
    </div>
    <div class="card">
      <h3>Total Responden</h3>
      <p class="big">{{ $totalResponden ?? '—' }}</p>
    </div>
    <div class="card">
      <h3>Monitoring Records</h3>
      <p class="big">{{ $totalMonitoring ?? '—' }}</p>
    </div>
  </div>

  <div class="filter-section">
    <label>Pilih Dosen:</label>
    <select id="selectDosen" class="form-select">
      <option value="">-- pilih dosen --</option>
      @foreach($dosenList as $d)
        <option value="{{ $d->id }}">{{ $d->name }}</option>
      @endforeach
    </select>

    <label>Pilih Responden:</label>
    <select id="selectResponden" class="form-select">
      <option value="">-- pilih responden --</option>
    </select>
  </div>

  <div class="chart-card">
    <h3>Statistik Monitoring (sumbu X: sensor, sumbu Y: timestamp)</h3>
    <canvas id="lineChartSuperadmin"></canvas>
  </div>

  <div class="management">
    <h3>Manajemen Dosen</h3>
    <a href="{{ route('superadmin.dosen.index') }}" class="btn-secondary">Kelola Akun Dosen</a>
  </div>

  <div class="monitoring-list">
    <h3>Monitoring Overview</h3>
    {{-- @include('superadmin.monitoring.index_superadmin') partial table --}}
    <a href="{{ route('superadmin.monitoring') }}" class="btn btn-primary">Lihat Semua Monitoring</a>
  </div>
</section>

@push('scripts')
<script>
let chart;

function renderChart(data) {
  const ctx = document.getElementById('lineChartSuperadmin');

  if (chart) chart.destroy();

  chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: data.labels,
      datasets: [
        { label: 'Angle', data: data.datasets['Angle'], borderWidth: 2 },
        { label: 'Heel X', data: data.datasets['Heel X'], borderWidth: 2 },
        { label: 'Heel Y', data: data.datasets['Heel Y'], borderWidth: 2 },
        { label: 'Ankle X', data: data.datasets['Ankle X'], borderWidth: 2 },
        { label: 'Ankle Y', data: data.datasets['Ankle Y'], borderWidth: 2 },
        { label: 'Toe X', data: data.datasets['Toe X'], borderWidth: 2 },
        { label: 'Toe Y', data: data.datasets['Toe Y'], borderWidth: 2 },
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } }
    }
  });
}

document.getElementById('selectDosen').addEventListener('change', function () {
  const dosenId = this.value;

  fetch(`/superadmin/get-responden/${dosenId}`)
    .then(res => res.json())
    .then(data => {
      const selectRes = document.getElementById('selectResponden');
      selectRes.innerHTML = '<option value="">-- pilih responden --</option>';

      data.forEach(r => {
        selectRes.innerHTML += `<option value="${r.id}">${r.nama}</option>`;
      });
    });
});

document.getElementById('selectResponden').addEventListener('change', function () {
  const respondenId = this.value;

  fetch(`/superadmin/get-monitoring/${respondenId}`)
    .then(res => res.json())
    .then(data => {
      renderChart(data);
    });
});
</script>
@endpush
@endsection

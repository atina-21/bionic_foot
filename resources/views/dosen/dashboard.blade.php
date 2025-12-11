@extends('layouts.dosenlayout')

@section('title','Dashboard Dosen')

@section('content')
<section class="dashboard">
  <h2 style="font-size: 24px;"> <strong>Dashboard — Dosen</strong></h2>

  <div class="cards">
    <div class="card">
      <h3>My Responden</h3>
      <p class="big">{{ $myRespondenCount ?? '—' }}</p>
    </div>
    <div class="card">
      <h3>Today Responden</h3>
      <p class="big">{{ $todayRespondenCount ?? '—' }}</p>
    </div>
  </div>

  <div class="chart-card">
    <h3>Statistik Monitoring</h3>

    <select id="respondenSelect" class="form-control">
        <option value="">— Pilih Responden —</option>
        @foreach($respondenList as $r)
          <option value="{{ $r->id }}">{{ $r->nama }}</option>
        @endforeach
    </select>
    <canvas id="lineChartDosen" class="mt-3"></canvas>
  </div>

  <div class="monitoring-list">
    <h2 style="font-size: 24px; margin: 40px 0 0 0;"><strong>Overview Monitoring</strong></h2>
    <div class="table-card">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>Nama</th><th>Berat Badan</th><th>Tinggi</th>
            <th>No Rekam Medik</th><th>Sudut (°)</th>
            <th>Voltage</th><th>Weights</th><th>Temperature</th>
          </tr>
        </thead>

        <tbody>
        @foreach($monitorings as $m)
          <tr>
            <td>{{ $m->responden->id }}</td>
            <td>{{ $m->responden->nama }}</td>
            <td>{{ $m->responden->berat_badan }}</td>
            <td>{{ $m->responden->tinggi_badan }}</td>
            <td>{{ $m->responden->no_rekam_medik }}</td>
            <td>{{ $m->angle }}</td>
            <td>{{ $m->voltage }}</td>
            <td>{{ $m->weights }}</td>
            <td>{{ $m->temperature }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

    <a href="{{ route('dosen.monitoring') }}" class="btn btn-primary">Lihat Semua Monitoring</a>
  </div>

  <div class="responden-list" style="margin-top: 40px;">
    <h2 style="font-size: 24px;"><strong>Daftar Responden Saya</strong></h2>

    <div class="table-card" style="margin-top: 20px;">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Berat Badan</th>
            <th>Tinggi Badan</th>
            <th>No Rekam Medik</th>
          </tr>
        </thead>

        <tbody>
          @foreach($respondenList as $r)
          <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->nama }}</td>
            <td>{{ $r->berat_badan }}</td>
            <td>{{ $r->tinggi_badan }}</td>
            <td>{{ $r->no_rekam_medik }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="responden-actions" style="margin: 20px 0 40px 0;">
    <a href="{{ route('dosen.responden.index') }}" class="btn-primary" >Kelola Responden</a>
  </div>
</section>

@push('scripts')
<script>
let ctx = document.getElementById('lineChartDosen').getContext('2d');

// chart awal kosong
let chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: [],
      datasets: [
        { label: 'Angle (°)', data: [], fill: false },
        { label: 'Voltage', data: [], fill: false },
        { label: 'Weights', data: [], fill: false },
        { label: 'Temperature', data: [], fill: false },
      ]
    },
    options: {
      responsive: true,
      interaction: { mode: 'index' },
      plugins: { legend: { position: 'bottom' } },
      scales: {
          x: { title: { display: true, text: 'Timestamp' }},
          y: { title: { display: true, text: 'Sensor Value' }},
      }
    }
});

// ketika dropdown berubah
document.getElementById('respondenSelect').addEventListener('change', function() {
  let id = this.value;
  if (!id) return;

  fetch(`/dosen/chart-data/responden/${id}`)
    .then(res => res.json())
    .then(json => {
      chart.data.labels = json.timestamps;

      chart.data.datasets[0].data = json.angle;
      chart.data.datasets[1].data = json.voltage;
      chart.data.datasets[2].data = json.weights;
      chart.data.datasets[3].data = json.temperature;

      chart.update();
    });
});
</script>
@endpush
@endsection

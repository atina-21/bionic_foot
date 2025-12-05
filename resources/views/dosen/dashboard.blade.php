@extends('layouts.dosenlayout')

@section('title','Dashboard Dosen')

@section('content')
<section class="dashboard">
  <h2>Dashboard — Dosen</h2>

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

  <div class="responden-actions">
    <a href="{{ route('dosen.responden.index') }}" class="btn-secondary">Kelola Responden</a>
  </div>

  <div class="monitoring-list">
    <h3>Monitoring (Responden Milik Anda)</h3>
    <div class="table-card">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>Nama</th><th>Berat Badan</th><th>Tinggi</th>
            <th>No Rekam Medik</th><th>Sudut (°)</th>
            <th>Heel (x,y)</th><th>Ankle (x,y)</th><th>Toe (x,y)</th>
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

            <td>{{ $m->heel_x }}, {{ $m->heel_y }}</td>
            <td>{{ $m->ankle_x }}, {{ $m->ankle_y }}</td>
            <td>{{ $m->toe_x }}, {{ $m->toe_y }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

    <a href="{{ route('dosen.monitoring') }}" class="btn btn-primary">Lihat Semua Monitoring</a>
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
            { label: 'Heel X', data: [], fill: false },
            { label: 'Heel Y', data: [], fill: false },
            { label: 'Ankle X', data: [], fill: false },
            { label: 'Ankle Y', data: [], fill: false },
            { label: 'Toe X', data: [], fill: false },
            { label: 'Toe Y', data: [], fill: false },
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
            chart.data.datasets[1].data = json.heel_x;
            chart.data.datasets[2].data = json.heel_y;
            chart.data.datasets[3].data = json.ankle_x;
            chart.data.datasets[4].data = json.ankle_y;
            chart.data.datasets[5].data = json.toe_x;
            chart.data.datasets[6].data = json.toe_y;

            chart.update();
        });
});
</script>
@endpush
@endsection

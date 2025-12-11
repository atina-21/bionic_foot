@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<section class="dashboard">
  <h2 style="font-size: 24px;"><strong>Dashboard — Superadmin</strong></h2>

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

  <h2 style="font-size: 24px; padding-top: 40px; padding-bottom: 10px"><strong>Monitoring</strong></h2>
  <div class="filter-section">
    <label>Pilih Dosen:</label>
    <select id="selectDosen" class="form-select">
      <option value="">-- pilih dosen --</option>
      @foreach($dosenList as $d)
        <option value="{{ $d->id }}">{{ $d->name }}</option>
      @endforeach
    </select>

    <label>Pilih Responden:</label>
    <select id="selectResponden" class="form-select" disabled>
      <option value="">-- pilih responden --</option>
    </select>
  </div>

  <div class="chart-card">
    <h3>Statistik Monitoring (sumbu X: sensor, sumbu Y: timestamp)</h3>
    <!-- Update container chart dengan id untuk scroll (dari 5E) -->
    <div id="chartScrollWrapper" style="overflow-x: auto; white-space: nowrap;">
      <canvas id="lineChartSuperadmin" style="min-width:1200px;"></canvas>
    </div>
  </div>

  <div class="monitoring-list" style="padding-top: 20px;">
    <a href="{{ route('superadmin.monitoring') }}" class="btn btn-primary">Lihat Semua Monitoring</a>
  </div>

  <div class="management">
    <h2 style="font-size: 24px; padding-top: 40px;"><strong>Daftar Dosen</strong></h2>

    <table class="table table-bordered" style="margin-top: 15px;">
      <thead>
        <tr>
          <th>Nama Dosen</th>
          <th>Email</th>
          <th>Instansi</th>
          <th>Total Responden</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($dosenList as $d)
        <tr>
          <td>{{ $d->name }}</td>
          <td>{{ $d->email }}</td>
          <td>{{ $d->instansi ?? '—' }}</td>
          <td>{{ $d->responden->count() }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="management">
    <a href="{{ route('superadmin.dosen.index') }}" class="btn-primary" style="margin-top: 20px; ">Kelola Akun Dosen </a>
  </div>

  <div class="management">
    <h2 style="font-size: 24px; padding-top: 40px;"><strong>Daftar Responden</strong></h2>

    <label>Pilih Dosen:</label>
    <select id="listDosenResponden" class="form-select" style="max-width: 300px;">
      <option value="">-- pilih dosen --</option>
      @foreach($dosenList as $d)
        <option value="{{ $d->id }}">{{ $d->name }}</option>
      @endforeach
    </select>

    <table class="table table-bordered" style="margin-top: 15px;">
      <thead>
        <tr>
          <th>Nama Responden</th>
          <th>Berat Badan</th>
          <th>Tinggi</th>
          <th>No Rekam Medik</th>
        </tr>
      </thead>
      <tbody id="tableRespondenDosen">
        <tr><td colspan="11" class="text-center" style="text-align:center; padding:20px; color:#888;"><i>Pilih dosen terlebih dahulu</i></td></tr>
      </tbody>
    </table>
  </div>

</section>

@push('scripts')
<script>
let oldestTimestamp = null;
let newestTimestamp = null;
let isLoading = false;
const limit = 50;
let selectedResponden = null;  // Tambah variabel untuk tracking responden yang dipilih (diperlukan untuk load data tambahan)

let ctx = document.getElementById('lineChartSuperadmin').getContext('2d');

let chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: [],
      datasets: [
        { label: 'Angle', data: [], fill: false },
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

// Tambah fungsi updateChartWithNewData (dari 5D) setelah inisialisasi chart
function updateChartWithNewData(chunk, mode) {
    if (!chunk.labels.length) return;

    if (mode === "initial") {
        chart.data.labels = chunk.labels;
        chart.data.datasets[0].data = chunk.datasets.Angle;
        chart.data.datasets[1].data = chunk.datasets.Voltage;
        chart.data.datasets[2].data = chunk.datasets.Weights;
        chart.data.datasets[3].data = chunk.datasets.Temperature;
    }
    else if (mode === "append-older") {
        chart.data.labels.push(...chunk.labels);
        chart.data.datasets[0].data.push(...chunk.datasets.Angle);
        chart.data.datasets[1].data.push(...chunk.datasets.Voltage);
        chart.data.datasets[2].data.push(...chunk.datasets.Weights);
        chart.data.datasets[3].data.push(...chunk.datasets.Temperature);
    }
    else if (mode === "prepend-newer") {
        chart.data.labels.unshift(...chunk.labels.reverse());
        chart.data.datasets[0].data.unshift(...chunk.datasets.Angle.reverse());
        chart.data.datasets[1].data.unshift(...chunk.datasets.Voltage.reverse());
        chart.data.datasets[2].data.unshift(...chunk.datasets.Weights.reverse());
        chart.data.datasets[3].data.unshift(...chunk.datasets.Temperature.reverse());
    }

    // update timestamps
    oldestTimestamp = chart.data.labels[chart.data.labels.length - 1];
    newestTimestamp = chart.data.labels[0];

    chart.update();
}

document.getElementById('selectDosen').addEventListener('change', function () {
  const dosenId = this.value;
  const selectRes = document.getElementById('selectResponden');

  // reset responden + disable dulu
  selectRes.innerHTML = '<option value="">-- pilih responden --</option>';
  selectRes.disabled = true;

  if (!dosenId) return;

  fetch(`/superadmin/get-responden/${dosenId}`)
    .then(res => res.json())
    .then(data => {
      data.forEach(r => {
        selectRes.innerHTML += `<option value="${r.id}">${r.nama}</option>`;
      });
      // ENABLE setelah dosen dipilih & data berhasil di-load
      selectRes.disabled = false;
    });
});

document.getElementById('selectResponden').addEventListener('change', function () {
  const respondenId = this.value;
  if (!respondenId) return;

  selectedResponden = respondenId;  // Set selectedResponden untuk digunakan di load data tambahan

  // Ganti fetch dengan kode dari 5C (load 50 data terbaru)
  fetch(`/superadmin/get-monitoring-chunk?responden_id=${respondenId}&limit=${limit}`)
    .then(res => {
        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
        return res.json();
    })
    .then(chunk => {
        updateChartWithNewData(chunk, "initial");
    })
    .catch(err => {
        console.error('Error loading chart data:', err);
        alert('Gagal memuat data monitoring. Silakan coba lagi.');
    });
});

document.getElementById('listDosenResponden').addEventListener('change', function () {
  const dosenId = this.value;
  const tbody = document.getElementById('tableRespondenDosen');

  if (!dosenId) {
    tbody.innerHTML = `<tr><td colspan="4" class="text-center">Pilih dosen terlebih dahulu</td></tr>`;
    return;
  }

  fetch(`/superadmin/get-responden/${dosenId}`)
    .then(res => res.json())
    .then(list => {
      if (!list.length) {
        tbody.innerHTML = `<tr><td colspan="4" class="text-center">Tidak ada responden</td></tr>`;
        return;
      }

      tbody.innerHTML = '';

      list.forEach(r => {
        tbody.innerHTML += `
          <tr>
            <td>${r.nama}</td>
            <td>${r.berat_badan ?? '—'}</td>
            <td>${r.tinggi_badan ?? '—'}</td>
            <td>${r.no_rekam_medik ?? '—'}</td>
          </tr>
        `;
      });
    });
});

// Tambah event listener untuk infinite scroll horizontal (dari 5E) setelah event listeners lainnya
const wrapper = document.getElementById("chartScrollWrapper");

wrapper.addEventListener("scroll", function () {
    let maxScroll = wrapper.scrollWidth - wrapper.clientWidth;

    // Scroll ke kanan → load older
    if (wrapper.scrollLeft >= maxScroll - 50 && !isLoading) {
        loadOlderData();
    }

    // Scroll ke kiri → load newer
    if (wrapper.scrollLeft <= 50 && !isLoading) {
        loadNewerData();
    }
});

// Tambah fungsi loadOlderData dan loadNewerData (dari 5F) di akhir script
function loadOlderData() {
    if (!selectedResponden) return;
    
    isLoading = true;
    fetch(`/superadmin/get-monitoring-chunk?responden_id=${selectedResponden}&older_than=${oldestTimestamp}&limit=${limit}`)
      .then(res => {
          if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
          return res.json();
      })
      .then(chunk => {
          updateChartWithNewData(chunk, "append-older");
          isLoading = false;
      })
      .catch(err => {
          console.error('Error loading older data:', err);
          isLoading = false;
      });
}

function loadNewerData() {
    if (!selectedResponden) return;
    
    isLoading = true;
    fetch(`/superadmin/get-monitoring-chunk?responden_id=${selectedResponden}&newer_than=${newestTimestamp}&limit=${limit}`)
      .then(res => {
          if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
          return res.json();
      })
      .then(chunk => {
          updateChartWithNewData(chunk, "prepend-newer");
          isLoading = false;
      })
      .catch(err => {
          console.error('Error loading newer data:', err);
          isLoading = false;
      });
}

</script>
@endpush
@endsection
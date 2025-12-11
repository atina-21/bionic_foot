@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<div class="filter-section">
  <label>Pilih Dosen:</label>
  <select id="filterDosen" class="form-select">
    <option value="">-- pilih dosen --</option>
    @foreach($dosenList as $d)
      <option value="{{ $d->id }}">{{ $d->name }}</option>
    @endforeach
  </select>

  <label>Pilih Responden:</label>
  <select id="filterResponden" class="form-select" disabled>
    <option value="">-- pilih responden --</option>
  </select>
</div>

<div class="filter-section mt-3">
  <label>Rentang Tanggal:</label>
  <input type="date" id="startDate" class="form-control">
  <input type="date" id="endDate" class="form-control">
  <button id="applyFilter" class="btn btn-primary mt-2">Terapkan</button>
</div>

<div class="table-card">
  <table class="table">
    <thead>
      <tr>
        <th>Waktu</th><th>Dosen</th><th>Instansi</th><th>ID Responden</th><th>Nama</th><th>BB</th><th>Tinggi</th><th>No RM</th>
        <th>Angle</th><th>Voltage</th><th>Weights</th><th>Temperature</th>
      </tr>
    </thead>
    <tbody id="monitoringTable">
      <!-- Data awal akan digantikan oleh JS -->
      @foreach($monitorings as $m)
      <tr>
        <td>{{ $m->timestamp }}</td>
        <td>{{ $m->responden->dosen->name ?? '—' }}</td>
        <td>{{ $m->responden->dosen->instansi ?? '—' }}</td>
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

<div id="paginationButtons" class="mt-3"></div>

@push('scripts')
<script>
const dosenSelect = document.getElementById('filterDosen');
const respondenSelect = document.getElementById('filterResponden');
const tableBody = document.getElementById('monitoringTable');
const paginationButtons = document.getElementById('paginationButtons');

function showEmptyMessage() {
    tableBody.innerHTML = `
        <tr>
            <td colspan="11" style="text-align:center; padding:20px; color:#888;">
                <i>Tidak ada data monitoring</i>
            </td>
        </tr>
    `;
}

// Fungsi utama untuk load data dengan filter dan pagination (gabungan dari kedua kode)
function loadData(page = 1) {
    let params = new URLSearchParams({
        page: page,
        dosen_id: dosenSelect.value,
        responden_id: respondenSelect.value,
        start_date: document.getElementById('startDate').value,
        end_date: document.getElementById('endDate').value,
    });

    fetch(`/superadmin/get-monitoring-filtered?${params.toString()}`)
        .then(res => res.json())
        .then(json => {
            const data = json.data;
            const p = json.pagination;

            tableBody.innerHTML = "";

            if (data.length === 0) {
                showEmptyMessage();
                paginationButtons.innerHTML = "";
                return;
            }

            data.forEach(m => {
                tableBody.innerHTML += `
                    <tr>
                      <td>${m.timestamp}</td>
                      <td>${m.responden.dosen.name}</td>
                      <td>${m.responden.dosen.instansi ?? '—'}</td>
                      <td>${m.responden.id}</td>
                      <td>${m.responden.nama}</td>
                      <td>${m.responden.berat_badan}</td>
                      <td>${m.responden.tinggi_badan}</td>
                      <td>${m.responden.no_rekam_medik}</td>
                      <td>${m.angle}</td>
                      <td>${m.voltage}</td>
                      <td>${m.weights}</td>
                      <td>${m.temperature}</td>
                    </tr>`;
            });

            // Render pagination
            let btnHTML = "";

            if (p.current_page > 1) {
                btnHTML += `<button class="btn btn-light" onclick="loadData(${p.current_page - 1})">Prev</button>`;
            }

            if (p.current_page < p.last_page) {
                btnHTML += `<button class="btn btn-light ms-2" onclick="loadData(${p.current_page + 1})">Next</button>`;
            }

            paginationButtons.innerHTML = btnHTML;
        });
}

// --- WHEN DOSEN SELECTED --- (dari kode asli, dengan integrasi loadData)
dosenSelect.addEventListener('change', function () {
    const dosenId = this.value;

    // Reset responden dropdown
    respondenSelect.innerHTML = '<option value="">-- pilih responden --</option>';
    respondenSelect.disabled = true;

    // If no dosen -> reset table
    if (!dosenId) {
        showEmptyMessage();
        paginationButtons.innerHTML = "";
        return;
    }

    // Load responden for dropdown (dari kode asli)
    fetch(`/superadmin/get-responden/${dosenId}`)
        .then(res => res.json())
        .then(data => {
            respondenSelect.disabled = false;

            data.forEach(r => {
                respondenSelect.innerHTML += `<option value="${r.id}">${r.nama}</option>`;
            });
        });

    // Load data dengan filter dosen (menggunakan loadData)
    loadData(1);
});

// --- WHEN RESPONDEN SELECTED --- (dari kode asli, dengan integrasi loadData)
respondenSelect.addEventListener('change', function () {
    const respondenId = this.value;

    if (!respondenId) return;

    // Load data dengan filter responden (menggunakan loadData)
    loadData(1);
});

// --- APPLY FILTER WAKTU --- (dari kode GPT)
document.getElementById("applyFilter").addEventListener("click", function () {
    loadData(1);
});

// Initial load (dari kode GPT)
loadData();
</script>
@endpush
@endsection
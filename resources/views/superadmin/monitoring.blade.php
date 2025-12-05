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
  <select id="filterResponden" class="form-select">
    <option value="">-- pilih responden --</option>
  </select>
</div>

<div class="table-card">
  <table class="table">
    <thead>
      <tr>
        <th>Dosen</th><th>Instansi</th><th>ID Responden</th><th>Nama</th>
        <th>BB</th><th>Tinggi</th><th>No RM</th>
        <th>Sudut</th><th>Heel X</th><th>Heel Y</th>
        <th>Ankle X</th><th>Ankle Y</th><th>Toe X</th><th>Toe Y</th>
      </tr>
    </thead>
    <tbody id="monitoringTable">
      @foreach($monitorings as $m)
      <tr>
        <td>{{ $m->responden->dosen->name ?? '—' }}</td>
        <td>{{ $m->responden->dosen->instansi ?? '—' }}</td>
        <td>{{ $m->responden->id }}</td>
        <td>{{ $m->responden->nama }}</td>
        <td>{{ $m->responden->berat_badan }}</td>
        <td>{{ $m->responden->tinggi_badan }}</td>
        <td>{{ $m->responden->no_rekam_medik }}</td>
        <td>{{ $m->angle }}</td>
        <td>{{ $m->heel_x }}</td>
        <td>{{ $m->heel_y }}</td>
        <td>{{ $m->ankle_x }}</td>
        <td>{{ $m->ankle_y }}</td>
        <td>{{ $m->toe_x }}</td>
        <td>{{ $m->toe_y }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@push('scripts')
<script>
document.getElementById('filterDosen').addEventListener('change', function () {
    const dosenId = this.value;

    fetch(`/superadmin/get-responden/${dosenId}`)
        .then(res => res.json())
        .then(data => {
            const selectRes = document.getElementById('filterResponden');
            selectRes.innerHTML = '<option value="">-- pilih responden --</option>';
            data.forEach(r => {
                selectRes.innerHTML += `<option value="${r.id}">${r.nama}</option>`;
            });
        });
});

document.getElementById('filterResponden').addEventListener('change', function () {
    const respondenId = this.value;

    fetch(`/superadmin/get-monitoring/${respondenId}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('monitoringTable');
            tbody.innerHTML = '';

            const info = data.responden;
            const labels = data.labels;

            const angle = data.datasets['Angle'];
            const heelX = data.datasets['Heel X'];
            const heelY = data.datasets['Heel Y'];
            const ankleX = data.datasets['Ankle X'];
            const ankleY = data.datasets['Ankle Y'];
            const toeX = data.datasets['Toe X'];
            const toeY = data.datasets['Toe Y'];

            for (let i = 0; i < labels.length; i++) {
                tbody.innerHTML += `
                  <tr>
                    <td>${info.dosen}</td>
                    <td>${info.instansi}</td>
                    <td>${info.id}</td>
                    <td>${info.nama}</td>
                    <td>${info.bb}</td>
                    <td>${info.tinggi}</td>
                    <td>${info.no_rm}</td>
                    <td>${angle[i]}</td>
                    <td>${heelX[i]}</td>
                    <td>${heelY[i]}</td>
                    <td>${ankleX[i]}</td>
                    <td>${ankleY[i]}</td>
                    <td>${toeX[i]}</td>
                    <td>${toeY[i]}</td>
                  </tr>`;
            }
        });
});
</script>
@endpush
@endsection
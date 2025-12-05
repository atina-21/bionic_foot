@extends('layouts.dosenlayout')

@section('title','Responden')

@section('content')
<div class="list-card">
  <div class="list-header">
    <h3>Daftar Responden</h3>
    <a href="{{ route('dosen.responden.create') }}" class="btn-primary">Tambah Responden</a>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>ID</th><th>Nama</th><th>Berat Badan (kg)</th><th>Tinggi (cm)</th><th>No Rekam Medik</th><th>Alamat</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($responden as $r)
      <tr>
        <td>{{ $r->id }}</td>
        <td>{{ $r->nama }}</td>
        <td>{{ $r->berat_badan }}</td>
        <td>{{ $r->tinggi_badan }}</td>
        <td>{{ $r->no_rekam_medik }}</td>
        <td>{{ $r->alamat }}</td>
        <td>
          <a href="{{ route('dosen.responden.edit',$r->id) }}" class="btn-secondary">Edit</a>
          <form style="display:inline" method="POST" action="{{ route('dosen.responden.destroy',$r->id) }}">
            @csrf @method('DELETE')
            <button class="btn-danger" onclick="return confirm('Hapus responden?')">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

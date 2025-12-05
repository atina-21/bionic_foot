@extends('layouts.dosenlayout')

@section('title','Tambah Responden')

@section('content')
<div class="form-card">
  <h3>Tambah Responden</h3>
  <form method="POST" action="{{ route('dosen.responden.store') }}">
    @csrf
    <label>Nama</label><input name="nama" required>
    <label>Berat Badan (kg)</label><input name="berat_badan" type="number" step="0.1">
    <label>Tinggi (cm)</label><input name="tinggi_badan" type="number">
    <label>No Rekam Medik</label><input name="no_rekam_medik">
    <label>Alamat</label><textarea name="alamat"></textarea>
    <button class="btn-primary" type="submit">Simpan</button>
  </form>
</div>
@endsection

@extends('layouts.dosenlayout')

@section('title','Edit Responden')

@section('content')
<div class="form-card">
  <h3>Edit Responden</h3>
  <form method="POST" action="{{ route('dosen.responden.update',$responden->id) }}">
    @csrf @method('PUT')
    <label>Nama</label><input name="nama" value="{{ $responden->nama }}" required>
    <label>Berat Badan (kg)</label><input name="berat_badan" type="number" step="0.1" value="{{ $responden->berat_badan }}">
    <label>Tinggi (cm)</label><input name="tinggi_badan" type="number" value="{{ $responden->tinggi_badan }}">
    <label>No Rekam Medik</label><input name="no_rekam_medik" value="{{ $responden->no_rekam_medik }}">
    <label>Alamat</label><textarea name="alamat">{{ $responden->alamat }}</textarea>
    <button class="btn-primary" type="submit">Update</button>
  </form>
</div>
@endsection

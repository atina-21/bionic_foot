@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<h2>Tambah Dosen</h2>

<form method="POST" action="{{ route('superadmin.dosen.store') }}">
  @csrf
  <label>Nama</label>
  <input type="text" name="name">

  <label>Email</label>
  <input type="email" name="email">

  <label>Instansi</label>
  <input type="text" name="instansi">

  <label>Password</label>
  <input type="password" name="password">

  <button class="btn-primary" type="submit">Simpan</button>
</form>
@endsection
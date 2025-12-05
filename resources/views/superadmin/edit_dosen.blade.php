@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<h2>Edit Dosen</h2>

<form method="POST" action="{{ route('superadmin.dosen.update',$dosen->id) }}">
  @csrf @method('PUT')

  <label>Nama</label>
  <input type="text" name="name" value="{{ $dosen->name }}">

  <label>Email</label>
  <input type="email" name="email" value="{{ $dosen->email }}">

  <label>Instansi</label>
  <input type="text" name="instansi" value="{{ $dosen->instansi }}">

  <button class="btn-primary">Update</button>
</form>
@endsection
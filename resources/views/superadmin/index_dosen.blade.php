@extends('layouts.superadminlayout')

@section('title','Dashboard Superadmin')

@section('content')
<section class="management">
  <h2>Manajemen Dosen</h2>

  <a href="{{ route('superadmin.dosen.create') }}" class="btn-secondary">Tambah Dosen</a>

  @if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  <table class="table">
    <thead>
      <tr>
        <th>ID</th><th>Nama</th><th>Email</th><th>Instansi</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($dosen as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->email }}</td>
            <td>{{ $d->instansi }}</td>
            <td>
            <a href="{{ route('superadmin.dosen.edit',$d->id) }}" class="btn-secondary">Edit</a>

            <form method="POST" action="{{ route('superadmin.dosen.destroy',$d->id) }}" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</section>
@endsection
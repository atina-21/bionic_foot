@extends('layouts.dosenlayout')

@section('title','Responden')

@section('content')
<div class="table-card">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Responden</th>
        <th>Berat Badan</th>
        <th>Tinggi</th>
        <th>No Rekam Medik</th>
        <th>Angle (°)</th><th>Voltage</th><th>Weights</th><th>Temperature</th>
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
        <td>{{ $m->voltage }}</td>
        <td>{{ $m->weights }}</td>
        <td>{{ $m->temperature }}</td>
        {{-- <td>{{ $m->heel_x }}</td>
        <td>{{ $m->heel_y }}</td>
        <td>{{ $m->ankle_x }}</td>
        <td>{{ $m->ankle_y }}</td>
        <td>{{ $m->toe_x }}</td>
        <td>{{ $m->toe_y }}</td> --}}
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
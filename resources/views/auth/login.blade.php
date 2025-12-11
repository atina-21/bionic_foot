@extends('layouts.auth')

@section('title','Login — BionicFoot')

@section('content')
<div class="auth-wrapper">
  <div class="auth-card">
      <h2 class="auth-title">Login to Bionic Foot</h2>

      <form method="POST" action="{{ route('login') }}">
          @csrf

          <label>Email</label>
          <input type="email" name="email" required>

          <label>Password</label>
          <input type="password" name="password" required>

          <button class="btn-primary" type="submit">Login</button>

          <a href="{{ url('/') }}" class="auth-back">Back to Home</a>
      </form>
  </div>
</div>
@endsection

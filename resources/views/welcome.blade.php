@extends('layouts.app')

@section('title', 'Bionic — Landing')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
  <div class="hero-left">
    <h1 class="hero-title">Bionic Foot</h1>
    <p class="hero-overview">
      Pantau dan analisis gerakan kaki prostetik secara real-time untuk mendukung penelitian, pembelajaran, dan pengembangan perangkat bionik.
    </p>
    <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang</a>
  </div>

  <div class="hero-right">
    <video controls class="hero-video" src="{{ asset('videos/bionic_foot.mp4') }}"></video>
  </div>
</section>

{{-- ================= OVERVIEW SECTION ================= --}}
<section class="overview-section">
  <div class="overview-inner">

    <h2 class="overview-title">Apa Itu Bionic Foot?</h2>

    <p class="overview-text">
      <strong>Bionic Foot</strong> adalah perangkat kaki prostetik yang dirancang untuk meniru perilaku langkah manusia secara natural. 
      Saat injakan terjadi, ujung kaki bergerak mengikuti beban dan posisi tumit, memberikan pergerakan yang responsif layaknya kaki normal. 
      Ketika kaki terangkat, ujung kaki menyesuaikan sudutnya secara otomatis untuk mengikuti pola berjalan manusia.
    </p>

    <p class="overview-text">
      Sistem ini terhubung dengan aplikasi desktop yang memungkinkan pemantauan terhadap:
    </p>

    <ul class="overview-list">
      <li>Sudut posisi kaki</li>
      <li>Beban sensor</li>
      <li>Temperatur perangkat</li>
      <li>Tegangan baterai</li>
      <li>Timestamp setiap pembacaan</li>
    </ul>

    <p class="overview-text">
      Dengan data lengkap tersebut, peneliti dapat menganalisis performa prostetik secara detail dan mengembangkan teknologi bionik yang lebih baik.
    </p>

  </div>
</section>

{{-- ================= FEATURE SECTION ================= --}}
{{-- <section class="feature-section">
  <h2 class="feature-title">Fitur Unggulan</h2>
  <p class="feature-subtitle">Teknologi pendukung untuk analisis data prostetik</p>

  <div class="feature-grid">

    <div class="feature-card">
      <h3>Monitoring Real-time</h3>
      <p>Pemantauan sudut, beban sensor, temperatur, dan tegangan secara langsung.</p>
    </div>

    <div class="feature-card">
      <h3>Akurasi Data Tinggi</h3>
      <p>Data sensor yang stabil dan representatif untuk kebutuhan penelitian.</p>
    </div>

    <div class="feature-card">
      <h3>Analisis Langkah</h3>
      <p>Menampilkan pola injakan dan pergerakan kaki prostetik secara detail.</p>
    </div>

  </div>
</section> --}}

{{-- ================= STATISTICS ================= --}}
{{-- <section class="stats-section">

  <div class="stat-item">
    <div class="stat-value">99%</div>
    <div class="stat-label">Akurasi Pembacaan</div>
  </div>

  <div class="stat-item">
    <div class="stat-value">24/7</div>
    <div class="stat-label">Monitoring</div>
  </div>

  <div class="stat-item">
    <div class="stat-value">5000+</div>
    <div class="stat-label">Data Points</div>
  </div>

  <div class="stat-item">
    <div class="stat-value">Fast</div>
    <div class="stat-label">Processing</div>
  </div>

</section> --}}

{{-- ================= CTA BLOCK ================= --}}
<section class="cta-section">
  <h2 class="cta-title">Siap Memulai Monitoring?</h2>
  <p class="cta-desc">Akses dashboard untuk melihat data pergerakan kaki prostetik secara real-time.</p>

  <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang</a>
</section>

@endsection

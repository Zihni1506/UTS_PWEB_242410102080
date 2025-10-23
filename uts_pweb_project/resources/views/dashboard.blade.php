@extends('layouts.app')

@section('title','Dashboard')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Dashboard</h1>
  </div>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title">Selamat datang, {{ $username }}!</h5>
      <p class="card-text">Ini adalah halaman dashboard. Username dikirim melalui query parameter (?username=...)</p>
      <a href="{{ route('profile', ['username' => $username]) }}" class="btn btn-outline-primary">Lihat Profile</a>
    </div>
  </div>
@endsection

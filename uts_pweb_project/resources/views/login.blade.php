@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2 class="mb-3">Login</h2>
    <form action="{{ route('login.submit') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" type="text" class="form-control" value="{{ old('username') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <button class="btn btn-primary">Masuk</button>
    </form>
  </div>
</div>
@endsection

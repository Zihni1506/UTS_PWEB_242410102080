@extends('layouts.app')

@section('title','Pengelolaan')

@section('content')
  <h1>Pengelolaan</h1>
  <p>Contoh menampilkan list data dari controller ke view (looping).</p>

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Stok</th>
          <th>Harga</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $item)
          <tr>
            <td>{{ $item['id'] }}</td>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['stock'] }}</td>
            <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="row mt-4">
    @foreach($items as $it)
      <div class="col-md-3">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">{{ $it['name'] }}</h5>
            <p class="card-text">Stok: {{ $it['stock'] }}</p>
            <p class="card-text">Harga: Rp {{ number_format($it['price'],0,',','.') }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection

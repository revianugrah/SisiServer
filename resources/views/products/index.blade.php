@extends('layouts.app')

@section('title','Daftar Produk')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Daftar Produk</h4>
  <a href="{{ route('products.create') }}" class="btn btn-success">Tambah Produk</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stock</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    @forelse($products as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td>{{ $p->name }}</td>
      <td>Rp {{ number_format($p->price,0,',','.') }}</td>
      <td>{{ $p->stock }}</td>
      <td>
        <a href="{{ route('products.show',$p->id) }}" class="btn btn-primary btn-sm">Lihat</a>
        <a href="{{ route('products.edit',$p->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('products.destroy',$p->id) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk?')">Hapus</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada produk.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $products->links() }}
@endsection

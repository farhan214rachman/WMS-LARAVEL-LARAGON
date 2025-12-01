@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Inventaris Produk</h5>
        <a href="{{ route('products.create') }}" class="btn btn-light btn-sm">
            + Tambah Produk Baru
        </a>
    </div>
    <div class="card-body">
        
        <!-- Pesan Sukses -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th> <!-- 1. HEADER DESKRIPSI DITAMBAHKAN -->
                    <th>Stok</th>
                    <th width="200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ $product->sku }}</span></td>
                    <td>{{ $product->name }}</td>
                    
                    <!-- 2. DATA DESKRIPSI DITAMBAHKAN -->
                    <td>{{ $product->description ?? '-' }}</td>

                    <td>
                        <!-- 3. LOGIKA WARNA STOK DITAMBAHKAN -->
                        @if($product->stock <= 3)
                            <span class="text-danger fw-bold">{{ $product->stock }} (Kritis!)</span>
                        
                        @elseif($product->stock >= 4 && $product->stock <= 6)
                            <span class="text-warning fw-bold" >{{ $product->stock }} (Safety Stock!)</span>
                        
                        @else
                            {{ $product->stock }} 
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            
                            <a class="btn btn-warning btn-sm" href="{{ route('products.edit', $product->id) }}">
                                Edit
                            </a>

                            @csrf
                            @method('DELETE')
                            
                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <!-- Colspan diubah jadi 6 karena kolom bertambah -->
                    <td colspan="6" class="text-center">Belum ada data produk. Silakan tambah data baru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
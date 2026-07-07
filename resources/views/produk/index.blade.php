@extends('layouts.app')

@section('title', 'Data Produk - TokoKita')

@section('content')
<div class="container mt-4">

    {{-- ===== HEADER BUTTON ===== --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>Data Produk</h3>

        <div class="d-flex gap-2">

            {{-- Export PDF --}}
@auth
    @if(Auth::user()->role == 'admin_produk')
        <a href="{{ route('produk.pdf') }}" class="btn btn-danger">
            Export PDF
        </a>
    @endif
@endauth

            {{-- Tambah Sekarang --}}
            <a href="{{ route('produk.create') }}" class="btn btn-success">
                + Tambah Sekarang
            </a>

        </div>

    </div>

    {{-- ===== LIST PRODUK ===== --}}
    <div class="row">
        @foreach($data_produk as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm bg-white text-dark"
                     style="border-radius: 8px; overflow: hidden;">

                    {{-- Gambar Produk --}}
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             class="card-img-top"
                             alt="{{ $item->nama_produk }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Tidak+Ada+Foto"
                             class="card-img-top"
                             alt="No Image"
                             style="height: 200px; object-fit: cover;">
                    @endif

                    {{-- Info Produk --}}
                    <div class="card-body d-flex flex-column">

                        <h3 class="card-title font-weight-bold h4 mb-1">
                            {{ $item->nama_produk }}
                        </h3>

                        <h6 class="text-muted mb-3">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </h6>

                        <p class="card-text text-secondary mb-2">
                            {{ $item->deskripsi }}
                        </p>

                        <p class="mt-auto mb-3">
                            <strong>Stok:</strong> {{ $item->stok }}
                        </p>

                        {{-- ROLE ADMIN --}}
                        @auth
                            @if(auth()->user()->role === 'admin_produk')

                                <div class="d-flex gap-2">

                                    <a href="{{ route('produk.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('produk.destroy', $item->id) }}"
                                          method="POST"
                                          class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            @elseif(auth()->user()->role === 'customer_produk')

                                {{-- CUSTOMER BELI --}}
                                <form action="{{ route('order.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $item->id }}">

                                    <div class="mb-2">
                                        <label class="form-label small">Jumlah</label>
                                        <input type="number"
                                               name="jumlah"
                                               value="1"
                                               min="1"
                                               max="{{ $item->stok }}"
                                               class="form-control"
                                               required>
                                    </div>

                                    <button type="submit"
                                            class="btn btn-success w-100"
                                            {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        {{ $item->stok > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                                    </button>
                                </form>

                            @endif
                        @endauth

                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
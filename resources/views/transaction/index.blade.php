@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
    <h1 class="font-weight-bold text-dark">Data Transaksi</h1>
@stop

@section('content')

{{-- ================= STYLE TAMBAHAN ================= --}}
<style>
    /* Card Styling */
    .card-modern {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Modern Buttons */
    .btn-modern {
        border-radius: 12px;
        padding: 8px 18px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }
    .btn-add { background: #2563eb; color: white; }
    .btn-add:hover { background: #1d4ed8; transform: translateY(-2px); color: white; }

    /* Table Styling */
    .table-modern thead {
        background-color: #f9fafb;
        color: #6b7280;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
    }
    .table-modern tbody tr { transition: background 0.2s; }
    .table-modern tbody tr:hover { background-color: #f3f4f6; }

    /* Badge Status - Custom Design */
    .status-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* 1. Proses */
    .status-proses {
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    /* 2. Selesai */
    .status-selesai {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    /* 3. Diambil */
    .status-diambil {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .money-text {
        font-weight: 700;
        color: #059669;
    }

    .search-input {
        border-radius: 10px 0 0 10px !important;
        border: 1px solid #e5e7eb;
    }
    .search-btn {
        border-radius: 0 10px 10px 0 !important;
    }
</style>

{{-- ================= KONTEN ================= --}}
<div class="card card-modern">

    {{-- Header dengan Tombol Tambah --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom-0">
        <h5 class="mb-0 font-weight-bold"><i class="fas fa-list-alt mr-2 text-primary"></i>Daftar Transaksi</h5>
        <a href="{{ route('transaction.create') }}" class="btn btn-modern btn-add shadow-sm">
            <i class="fas fa-plus-circle mr-1"></i> Transaksi Baru
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="card-body bg-light border-top border-bottom py-3">
        <form method="GET" action="{{ route('transaction.index') }}">
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control search-input"
                               placeholder="Cari nama customer..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary search-btn px-4" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel Utama --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-modern m-0">
                <thead class="text-center">
                    <tr>
                        <th width="60">No</th>
                        <th class="text-left">Customer</th>
                        <th class="text-left">Layanan</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $key => $t)
                    <tr class="text-center align-middle">
                        <td><span class="text-muted">{{ $transactions->firstItem() + $key }}</span></td>

                        <td class="text-left">
                            <div class="font-weight-bold text-dark">{{ $t->customer->nama_customer }}</div>
                            <small class="text-muted"><i class="fas fa-id-card fa-xs mr-1"></i>ID: #{{ $t->id }}</small>
                        </td>

                        <td class="text-left">
                            <span class="text-dark">{{ $t->service->nama_layanan ?? $t->service->nama_service }}</span>
                        </td>

                        <td class="font-weight-bold">{{ $t->qty }}</td>

                        <td class="money-text">
                            Rp {{ number_format($t->total, 0, ',', '.') }}
                        </td>

                        {{-- STATUS KETERANGAN --}}
                        <td>
                            @if($t->status == 'proses')
                                <div class="status-badge status-proses">
                                    <i class="fas fa-sync-alt fa-spin"></i> Sedang Diproses
                                </div>
                            @elseif($t->status == 'selesai')
                                <div class="status-badge status-selesai">
                                    <i class="fas fa-check-circle text-success"></i> Selesai / Siap Ambil
                                </div>
                            @elseif($t->status == 'diambil')
                                <div class="status-badge status-diambil">
                                    <i class="fas fa-handshake"></i> Sudah Diambil
                                </div>
                            @else
                                <span class="badge badge-secondary">{{ $t->status }}</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('transaction.edit', $t->id) }}"
                                   class="btn btn-sm btn-outline-warning mx-1 rounded-circle" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form action="{{ route('transaction.destroy', $t->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle mx-1" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <p class="text-muted mb-0 font-italic">Tidak ada data transaksi ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer Pagination --}}
    <div class="card-footer bg-white border-top-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Menampilkan {{ $transactions->count() }} data transaksi</small>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>

@stop

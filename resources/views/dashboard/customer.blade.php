@extends('adminlte::page')

@section('title', 'Dashboard Customer')

@section('content')
<div class="py-3">

  {{-- Header --}}
  <div class="mb-4">
    <h4 style="font-weight:500">Pilih Layanan</h4>
    <p class="text-muted" style="font-size:13px">Pilih layanan laundry sesuai kebutuhan kamu</p>
  </div>

  {{-- Layanan --}}
  <div class="row g-3">
    @foreach([
      [
        'nama' => 'Cuci Kiloan',
        'desc' => 'Cuci bersih per kg, cepat & wangi',
        'icon' => 'fa-tint',
        'warna' => '#378ADD'
      ],
      [
        'nama' => 'Setrika Rapih',
        'desc' => 'Pakaian rapi & siap pakai',
        'icon' => 'fa-magic',
        'warna' => '#639922'
      ],
      [
        'nama' => 'Dry Cleaning',
        'desc' => 'Untuk pakaian spesial & sensitif',
        'icon' => 'fa-star',
        'warna' => '#BA7517'
      ],
    ] as $layanan)

    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-3 h-100 p-3 text-center">

        <div class="mb-3">
          <i class="fas {{ $layanan['icon'] }}"
             style="font-size:30px;color:{{ $layanan['warna'] }}"></i>
        </div>

        <h6 style="font-weight:600">{{ $layanan['nama'] }}</h6>
        <p class="text-muted" style="font-size:12px">{{ $layanan['desc'] }}</p>

        <a href="{{ route('customer.transaction.create') }}"
           class="btn btn-sm mt-2"
           style="background:#3C3489;color:#fff;border-radius:8px">
           Pesan Sekarang
        </a>

      </div>
    </div>

    @endforeach
  </div>

</div>
@stop

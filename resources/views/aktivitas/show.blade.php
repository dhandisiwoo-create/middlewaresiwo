@extends('layouts.app')

@section('content')
<h2 style="font-family:'Raleway'; font-size:28px; margin-bottom:20px;">Detail Aktivitas</h2>

<div style="background:white; padding:20px; border-radius:12px; box-shadow:0 0 10px rgba(0,0,0,0.07);">

    <p><strong>Nama:</strong><br>{{ $aktivitas->nama }}</p>
    <p><strong>Deskripsi:</strong><br>{{ $aktivitas->deskripsi }}</p>
    <p><strong>Alamat:</strong><br>{{ $aktivitas->alamat }}</p>

    <p><strong>Status:</strong><br>
        @if($aktivitas->status)
            <span style="color:#27c46b; font-weight:600;">Selesai ✔</span>
        @else
            <span style="color:#ff5757; font-weight:600;">Belum ❌</span>
        @endif
    </p>

    <a href="{{ route('aktivitas.edit', $aktivitas->id) }}" 
       style="background:#ffaa00; padding:10px 20px; color:white; text-decoration:none; border-radius:10px;">
       Edit
    </a>

    <a href="{{ route('aktivitas.index') }}" style="margin-left:10px; color:#444;">Kembali</a>
</div>
@endsection

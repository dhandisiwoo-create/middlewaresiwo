@extends('layouts.app')

@section('content')
<h2 style="font-family:'Raleway'; font-size:28px; margin-bottom:20px;">Edit Aktivitas</h2>

<form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Aktivitas:</label>
    <input type="text" name="nama" value="{{ $aktivitas->nama }}" required
           style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">

    <label>Deskripsi:</label>
    <textarea name="deskripsi" rows="4"
              style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">{{ $aktivitas->deskripsi }}</textarea>

    <label>Alamat:</label>
    <input type="text" name="alamat" value="{{ $aktivitas->alamat }}" 
           style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">

    <label>Tanggal:</label>
    <input type="date" name="tanggal" value="{{ $aktivitas->tanggal }}" required
           style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">

    <label>Status:</label>
    <select name="status" required
            style="width:100%; padding:12px; margin-bottom:20px; border-radius:10px; border:1px solid #ccc;">
        <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}>Belum Selesai</option>
        <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}>Selesai</option>
    </select>

    <button type="submit" style="background:#ffaa00; padding:12px 20px; color:white; border:none; border-radius:10px; font-weight:600;">
        Update
    </button>

    <a href="{{ route('aktivitas.index') }}" style="margin-left:10px; color:#444;">Batal</a>
</form>
@endsection

@extends('layouts.app')

@section('content')
<h2 style="font-family:'Raleway'; font-size:28px; margin-bottom:20px;">Daftar Aktivitas</h2>

<a href="{{ route('aktivitas.create') }}" 
   style="background:#4f8cff; padding:10px 18px; color:white; text-decoration:none; 
   border-radius:10px; font-weight:600;">
   + Tambah Aktivitas
</a>

<table style="width:100%; margin-top:20px; border-collapse:collapse;">
    <thead>
        <tr style="background:#e9efff;">
            <th style="padding:12px;">Nama</th>
            <th style="padding:12px;">Deskripsi</th>
            <th style="padding:12px;">Alamat</th>
            <th style="padding:12px;">Status</th>
            <th style="padding:12px;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($aktivitas as $item)
        <tr style="border-bottom:1px solid #ddd;">
            <td style="padding:10px;">{{ $item->nama }}</td>
            <td style="padding:10px;">{{ $item->deskripsi }}</td>
            <td style="padding:10px;">{{ $item->alamat }}</td>
            
            <td style="padding:10px;">
                <form action="{{ route('aktivitas.toggle', $item->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button style="padding:8px 15px; border:none; border-radius:8px;
                                   cursor:pointer; 
                                   background:{{ $item->status ? '#27c46b' : '#ff5757' }};
                                   color:white;">
                        {{ $item->status ? 'Selesai' : 'Belum' }}
                    </button>
                </form>
            </td>

            <td style="padding:10px;">
                <a href="{{ route('aktivitas.show', $item->id) }}" style="color:#4f8cff; margin-right:10px;">Detail</a>
                <a href="{{ route('aktivitas.edit', $item->id) }}" style="color:#ffaa00; margin-right:10px;">Edit</a>
                <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" 
                            style="color:#ff3b3b; background:none; border:none; cursor:pointer;">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

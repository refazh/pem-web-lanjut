@extends('layouts.main')
@section('title', 'Katalog Karyawan')
@section('content')

    <h2>Departemen Karyawan : {{ $departemen }}</h2>
  
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($karyawan as $kry)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kry['nama'] }}</td>
                    <td>{{ $kry['jabatan'] }}</td>
                    <td>
                        @if ($kry['is_active'] == 0)
                            <span class="text-danger">Non-Aktif</span>
                        @else
                            <span class="badge badge-success">Aktif</span>
                        @endif
                    </td>
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data karyawan dalam katalog
                        ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px;">
        <p><strong>Total Karyawan:</strong> {{ count($karyawan) }}</p>
    </div>
@endsection

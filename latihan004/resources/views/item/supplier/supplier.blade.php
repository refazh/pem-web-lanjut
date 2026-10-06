@extends('layouts.main')
@section('title', 'Katalog Supplier')
@section('content')

    <h2>Katalog Supplier : {{ $wilayah }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supplier as $sup)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $sup['nama'] }}</td>
                    <td>{{ $sup['alamat'] }}</td>
                    <td>
                        @if ($sup['is_active'] == 0)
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
                    <td colspan="5" style="text-align: center;">Tidak ada data supplier dalam katalog
                        ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px;">
        <p><strong>Total Supplier:</strong> {{ count($supplier) }}</p>
    </div>
@endsection

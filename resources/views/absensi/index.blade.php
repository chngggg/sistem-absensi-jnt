@extends('layouts.app')

@section('title', 'Data Absensi - J&T Express')

@section('header-title', 'Data Absensi')
@section('header-subtitle', 'Kelola data presensi karyawan J&T Express')

@section('content')
<!-- Filter Section -->
<div class="table-container" style="margin-bottom: 20px;">
    <form action="{{ route('absensi.index') }}" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 1; min-width: 150px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" style="padding: 8px 12px;">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" style="padding: 8px 12px;">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">Status</label>
            <select name="status" class="form-control" style="padding: 8px 12px;">
                <option value="">Semua Status</option>
                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="alfa" {{ request('status') == 'alfa' ? 'selected' : '' }}>Alfa</option>
            </select>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Filter
            </button>
            <a href="{{ route('absensi.index') }}" class="btn btn-warning">
                <i class="fas fa-undo"></i> Reset
            </a>
        </div>
    </form>
</div>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="color: #cc0000; margin: 0;">
                <i class="fas fa-clipboard-list"></i> Data Absensi
            </h3>
            <span style="background: #f8f4f4; padding: 3px 12px; border-radius: 12px; font-size: 13px; color: #666;">
                Total: {{ $absensis->count() }}
            </span>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('absensi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Absensi
            </a>
            <button onclick="exportData()" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export
            </button>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama Karyawan</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 12%;">Jam Masuk</th>
                    <th style="width: 12%;">Jam Keluar</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 14%;">Metode</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensis as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: #cc0000; color: white; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;">
                                {{ strtoupper(substr($item->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #333; font-size: 14px;">{{ $item->user->name }}</div>
                                <div style="font-size: 11px; color: #999;">{{ $item->user->kode_karyawan ?? $item->user->nip }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $item->jam_masuk ? date('H:i', strtotime($item->jam_masuk)) : '-' }}</td>
                    <td>{{ $item->jam_keluar ? date('H:i', strtotime($item->jam_keluar)) : '-' }}</td>
                    <td>
                        <span style="background: {{ $item->status == 'hadir' ? '#28a745' : ($item->status == 'izin' ? '#ffc107' : ($item->status == 'sakit' ? '#17a2b8' : '#dc3545')) }}; 
                                     color: white; 
                                     padding: 4px 12px; 
                                     border-radius: 12px; 
                                     font-size: 11px; 
                                     text-transform: capitalize;
                                     display: inline-block;
                                     font-weight: 600;">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        @if($item->metode_absen)
                        <span style="background: #e9ecef; padding: 3px 10px; border-radius: 12px; font-size: 11px; color: #495057;">
                            <i class="fas {{ $item->metode_absen == 'qr' ? 'fa-qrcode' : ($item->metode_absen == 'face' ? 'fa-user-check' : 'fa-pen') }}"></i>
                            {{ ucfirst($item->metode_absen) }}
                        </span>
                        @else
                        <span style="color: #999; font-size: 12px;">Manual</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <a href="{{ route('absensi.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('absensi.destroy', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm delete-confirm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">
                        <i class="fas fa-clipboard" style="font-size: 40px; color: #ddd; display: block; margin-bottom: 15px;"></i>
                        <p style="color: #999; font-size: 16px;">Belum ada data absensi</p>
                        <a href="{{ route('absensi.create') }}" class="btn btn-primary" style="margin-top: 10px;">
                            <i class="fas fa-plus"></i> Tambah Absensi
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    function exportData() {
        // Ambil parameter filter saat ini
        const params = new URLSearchParams(window.location.search);
        window.location.href = '{{ route("absensi.export") }}?' + params.toString();
    }
</script>
@endpush
@endsection
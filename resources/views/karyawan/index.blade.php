@extends('layouts.app')

@section('title', 'Data Karyawan - J&T Express Presensi System')

@section('header-title', 'Data Karyawan')
@section('header-subtitle', 'Manajemen data karyawan J&T Express')

@section('content')
<!-- Filter & Search Section -->
<div class="table-container" style="margin-bottom: 20px;">
    <form action="{{ route('karyawan.index') }}" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
        <!-- Search -->
        <div style="flex: 2; min-width: 200px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">
                <i class="fas fa-search" style="color: #cc0000;"></i> Cari Karyawan
            </label>
            <div style="display: flex; gap: 5px;">
                <input type="text" name="search" class="form-control"
                    placeholder="Nama, email, NIP, atau kode karyawan..."
                    value="{{ request('search') }}"
                    style="flex: 1; padding: 8px 12px;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 15px;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Filter Jabatan -->
        <div style="flex: 1; min-width: 150px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">
                <i class="fas fa-briefcase" style="color: #cc0000;"></i> Jabatan
            </label>
            <select name="jabatan" class="form-control" style="padding: 8px 12px;">
                <option value="">Semua Jabatan</option>
                @foreach($jabatanList as $jabatan)
                <option value="{{ $jabatan }}" {{ request('jabatan') == $jabatan ? 'selected' : '' }}>
                    {{ $jabatan }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Status -->
        <!-- <div style="flex: 1; min-width: 120px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">
                <i class="fas fa-circle" style="color: #cc0000;"></i> Status
            </label>
            <select name="status" class="form-control" style="padding: 8px 12px;">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
        </div> -->

        <!-- Sorting -->
        <div style="flex: 1; min-width: 150px;">
            <label style="color: #666; font-size: 13px; font-weight: 600;">
                <i class="fas fa-sort" style="color: #cc0000;"></i> Urutkan
            </label>
            <div style="display: flex; gap: 5px;">
                <select name="sort" class="form-control" style="padding: 8px 12px; flex: 1;">
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama</option>
                    <option value="jabatan" {{ request('sort') == 'jabatan' ? 'selected' : '' }}>Jabatan</option>
                    <option value="kode_karyawan" {{ request('sort') == 'kode_karyawan' ? 'selected' : '' }}>Kode Karyawan</option>
                    <option value="nip" {{ request('sort') == 'nip' ? 'selected' : '' }}>NIP</option>
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Tanggal Bergabung</option>
                </select>
                <select name="direction" class="form-control" style="padding: 8px 12px; width: 80px;">
                    <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>⬆ A-Z</option>
                    <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>⬇ Z-A</option>
                </select>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex; gap: 5px; align-items: flex-end;">
            <button type="submit" class="btn btn-primary" style="padding: 8px 20px;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-warning" style="padding: 8px 20px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Data Table -->
<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <h3 style="color: #cc0000; margin: 0;">
                <i class="fas fa-users" style="color: #cc0000;"></i> Data Karyawan
            </h3>
            <span style="background: #f8f4f4; padding: 4px 14px; border-radius: 12px; font-size: 13px; color: #666;">
                <i class="fas fa-user" style="color: #cc0000;"></i> Total: {{ $karyawan->count() }}
            </span>
        </div>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Karyawan
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">
                        <i class="fas fa-qrcode" style="color: #cc0000;"></i> Kode Karyawan
                    </th>
                    <th style="width: 20%;">
                        <i class="fas fa-user" style="color: #cc0000;"></i> Nama
                    </th>
                    <th style="width: 20%;">
                        <i class="fas fa-envelope" style="color: #cc0000;"></i> Email
                    </th>
                    <th style="width: 15%;">
                        <i class="fas fa-briefcase" style="color: #cc0000;"></i> Jabatan
                    </th>
                    <th style="width: 15%;">
                        <i class="fas fa-phone" style="color: #cc0000;"></i> No. Telepon
                    </th>
                    <th style="width: 15%; text-align: center;">
                        <i class="fas fa-cogs" style="color: #cc0000;"></i> Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawan as $item)
                <tr>
                    <td>
                        <strong style="color: #cc0000; font-size: 13px;">{{ $item->kode_karyawan ?? $item->nip }}</strong>
                    </td>
                    <td>
                        <a href="{{ route('karyawan.show', $item->id) }}"
                            style="color: #078dc2; font-weight: 600; text-decoration: none; hover: underline;">
                            {{ $item->name }}
                        </a>
                        @if(!$item->is_active)
                        <span style="background: #dc3545; color: white; padding: 1px 8px; border-radius: 10px; font-size: 9px; margin-left: 5px;">
                            Non-Aktif
                        </span>
                        @endif
                    </td>
                    <td style="color: #333;">{{ $item->email }}</td>
                    <td>
                        <span style="background: #f8f4f4; padding: 2px 10px; border-radius: 12px; font-size: 12px; color: #666;">
                            {{ $item->jabatan }}
                        </span>
                    </td>
                    <td>{{ $item->no_telepon }}</td>
                    <td style="text-align: center;">
                        <div style="display: flex; gap: 5px; justify-content: center;">
                            <!-- <a href="{{ route('karyawan.show', $item->id) }}" class="btn btn-primary btn-sm" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a> -->
                            <a href="{{ route('karyawan.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" style="display: inline;">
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
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        <i class="fas fa-users" style="font-size: 40px; color: #ddd; display: block; margin-bottom: 15px;"></i>
                        <p style="color: #999; font-size: 16px;">Belum ada data karyawan</p>
                        @if(request('search') || request('jabatan') || request('status'))
                        <p style="color: #999; font-size: 14px;">
                            <i class="fas fa-info-circle"></i> Tidak ada hasil sesuai filter yang dipilih
                        </p>
                        <a href="{{ route('karyawan.index') }}" class="btn btn-primary" style="margin-top: 10px;">
                            <i class="fas fa-undo"></i> Reset Filter
                        </a>
                        @else
                        <a href="{{ route('karyawan.create') }}" class="btn btn-primary" style="margin-top: 10px;">
                            <i class="fas fa-plus"></i> Tambah Karyawan
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Info Tambahan -->
    @if($karyawan->count() > 0)
    <div style="margin-top: 15px; padding: 10px; background: #f8f4f4; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <span style="color: #666; font-size: 13px;">
            <i class="fas fa-info-circle" style="color: #cc0000;"></i>
            Menampilkan <strong style="color: #cc0000;">{{ $karyawan->count() }}</strong> karyawan
        </span>
        <!-- <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-primary" style="font-size: 12px; padding: 5px 15px;">
                <i class="fas fa-print"></i> Cetak
            </button>
            <a href="{{ route('karyawan.export') }}" class="btn btn-success" style="font-size: 12px; padding: 5px 15px;">
                <i class="fas fa-file-excel"></i> Export
            </a>
        </div> -->
    </div>
    @endif
</div>
@endsection
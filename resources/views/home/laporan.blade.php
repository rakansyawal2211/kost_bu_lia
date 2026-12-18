<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kerusakan - Kost Ibu Lia</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="padding:30px 6%;">

    <div class="laporan-header">
        <div>
            <h2>Laporan Kerusakan / Komplain Fasilitas Kamar</h2>
            <p style="font-size:14px;margin-top:4px;">Pencatatan kendala atau kerusakan fasilitas</p>
        </div>
        <a href="{{ route('home') }}" class="btn-kembali">← Kembali ke Halaman Utama</a>
    </div>

    @if(session('success'))
        <div class="alert-flash alert-success" style="margin:0 0 20px;max-width:none;">{{ session('success') }}</div>
    @endif

    <div class="laporan-cards">
        <div class="laporan-card">
            <h4>Total Laporan Kerusakan</h4>
            <div class="angka">{{ $totalLaporan }}</div>
        </div>
        <div class="laporan-card">
            <h4>Belum Ditangani (Baru)</h4>
            <div class="angka" style="color:#e74c3c;">{{ $totalBaru }}</div>
        </div>
        <div class="laporan-card">
            <h4>Selesai Diperbaiki</h4>
            <div class="angka" style="color:#25d366;">{{ $totalSelesai }}</div>
        </div>
    </div>

    <div class="laporan-box">
        <h3>+ Buat Laporan Kerusakan Baru</h3>
        <form method="POST" action="{{ route('laporan.store') }}" class="form-laporan-grid">
            @csrf
            <div class="laporan-input-row">
                <div class="laporan-field">
                    <label>Nama Penghuni *</label>
                    <input type="text" name="nama" value="{{ auth()->user()->name }}" required>
                </div>
                <div class="laporan-field">
                    <label>Nomor Kamar *</label>
                    <input type="text" name="kamar" placeholder="Contoh: Kamar No. 05" required>
                </div>
                <div class="laporan-field">
                    <label>Kategori / Jenis Kerusakan *</label>
                    <select name="jenis" required>
                        <option value="AC Tidak Dingin / Bocor">AC Tidak Dingin / Bocor</option>
                        <option value="Kamar Mandi / Pipa Mampet">Kamar Mandi / Pipa Mampet</option>
                        <option value="Kelistrikan / Lampu Mati">Kelistrikan / Lampu Mati</option>
                        <option value="Pintu / Jendela Rusak">Pintu / Jendela Rusak</option>
                        <option value="WiFi / Jaringan Bermasalah">WiFi / Jaringan Bermasalah</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="laporan-field">
                <label>Keterangan / Detail Kerusakan *</label>
                <textarea name="keterangan" rows="4" placeholder="Jelaskan detail kerusakan..." required></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="reset" class="btn" style="background:#95a5a6;">Reset</button>
                <button type="submit" class="btn">Kirim Laporan Kerusakan</button>
            </div>
        </form>
    </div>

    <div class="laporan-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
            <h3 style="margin:0;">Riwayat Laporan Kerusakan</h3>
            <button onclick="window.print()" class="btn">Cetak Daftar Laporan</button>
        </div>
        <div class="table-responsive">
            <table class="tabel-laporan">
                <thead>
                    <tr>
                        <th>No</th><th>Penghuni & Kamar</th><th>Jenis Kerusakan</th><th>Keterangan</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $i => $l)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $l->nama }}</strong><br><small>{{ $l->kamar }}</small></td>
                            <td>{{ $l->jenis }}</td>
                            <td>{{ $l->keterangan }}</td>
                            <td>
                                <span class="{{ $l->status === 'Selesai' ? 'badge-selesai' : ($l->status === 'Diproses' ? 'badge-proses' : 'badge-baru') }}">
                                    {{ $l->status }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('laporan.status', $l->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button class="btn-aksi btn-status">Status</button>
                                </form>
                                <form action="{{ route('laporan.destroy', $l->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus laporan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-aksi btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:25px;">Belum ada laporan kerusakan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>

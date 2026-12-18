<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Kost - Kost Ibu Lia</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <h2>KOST IBU LIA</h2>
        <p>Admin Dashboard</p>
    </div>
    <ul class="menu">
        <li><a href="#" class="active">Dashboard</a></li>
        <li><a href="#booking">Booking</a></li>
        <li><a href="#laporan">Laporan Masuk</a></li>
        @if($role === 'pemilik')
            <li><a href="#rekapPenghasilan">Rekap Penghasilan</a></li>
            <li><a href="#pembayaran">Data Pembayaran</a></li>
        @endif
        <li><a href="#kamar">Data Kamar</a></li>
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link">Logout</button>
            </form>
        </li>
    </ul>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Pantau pemasukan sewa, booking, dan laporan masuk secara real-time</p>
        </div>
        <div class="admin-name">{{ ucfirst($role) }} Kost Ibu Lia</div>
    </div>

    @if(session('success'))
        <div class="alert-flash alert-success">{{ session('success') }}</div>
    @endif

    <div class="stats">
        @if($role === 'pemilik')
            <div class="stat-card">
                <p>Total Pemasukan (Semua Lunas)</p>
                <h2 style="color:#28a745;">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
            </div>
        @endif
        <div class="stat-card">
            <p>Kamar Tersedia</p>
            <h2>{{ $kamarTersedia }}</h2>
        </div>
        <div class="stat-card">
            <p>Laporan Masuk (Baru)</p>
            <h2 style="color:#dc3545;">{{ $statLaporanBaru }}</h2>
        </div>
        <div class="stat-card">
            <p>Kamar Terisi</p>
            <h2>{{ $kamarTerisi }}</h2>
        </div>
    </div>

    @if($role === 'pemilik')
    <div class="content-box" id="rekapPenghasilan">
        <div class="content-header">
            <div>
                <h2>Rekapan Penghasilan Bulanan & Tahunan</h2>
                <p style="font-size:13px;color:#666;">Ringkasan otomatis pendapatan berstatus <strong>Lunas</strong>.</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:10px;">
                <label style="font-weight:bold;">Pilih Tahun:</label>
                <select name="tahun" onchange="this.form.submit()" style="padding:8px 12px;border-radius:8px;border:1px solid #ddd;">
                    @foreach($daftarTahun as $thn)
                        <option value="{{ $thn }}" {{ $tahunAktif == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="rekap-summary-grid">
            <div class="rekap-box-card">
                <span class="rekap-label">Total Penghasilan Tahun {{ $tahunAktif }}</span>
                <h3 style="color:#28a745;">Rp{{ number_format($totalTahunAktif, 0, ',', '.') }}</h3>
                <small>{{ $countTahunAktif }} transaksi lunas</small>
            </div>
            <div class="rekap-box-card">
                <span class="rekap-label">Rata-Rata Penghasilan / Bulan</span>
                <h3 style="color:#1769aa;">Rp{{ number_format($rataBulanan, 0, ',', '.') }}</h3>
                <small>Berdasarkan bulan aktif</small>
            </div>
            <div class="rekap-box-card">
                <span class="rekap-label">Total Keseluruhan (Semua Tahun)</span>
                <h3 style="color:#0d3e68;">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                <small>Akumulasi seluruh pemasukan lunas</small>
            </div>
        </div>

        <div class="rekap-tables-grid">
            <div class="table-wrapper">
                <table style="min-width:100%;">
                    <thead><tr><th>Bulan ({{ $tahunAktif }})</th><th>Transaksi</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($rekapBulanan as $row)
                            <tr>
                                <td><strong>{{ $row['nama'] }}</strong></td>
                                <td>{{ $row['count'] }} transaksi</td>
                                <td style="font-weight:bold;color:{{ $row['total'] > 0 ? '#28a745' : '#888' }};">Rp{{ number_format($row['total'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-wrapper">
                <table style="min-width:100%;">
                    <thead><tr><th>Tahun</th><th>Transaksi</th><th>Total Tahunan</th></tr></thead>
                    <tbody>
                        @foreach($rekapTahunan as $thn => $row)
                            <tr>
                                <td><strong>Tahun {{ $thn }}</strong></td>
                                <td>{{ $row['count'] }} transaksi</td>
                                <td style="font-weight:bold;color:#1769aa;">Rp{{ number_format($row['total'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- BOOKING -->
    <div class="content-box" id="booking">
        <div class="content-header">
            <h2>Daftar Booking Kamar</h2>
            <form action="{{ route('admin.booking.reset') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus SEMUA data booking?')">
                @csrf @method('DELETE')
                <button class="btn btn-tolak">Reset Daftar Booking</button>
            </form>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Nama</th><th>No. WA</th><th>Kamar</th><th>Tanggal Masuk</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->nomor_wa }}</td>
                            <td>{{ $b->kamar }}</td>
                            <td>{{ $b->tanggal_masuk }}</td>
                            <td>
                                <span class="status {{ $b->status === 'Lunas' ? 'status-lunas' : ($b->status === 'Diterima' ? 'status-terisi' : ($b->status === 'Ditolak' ? 'badge-baru' : 'status-booking')) }}">
                                    {{ $b->status }}{{ $b->metode_bayar ? ' ('.$b->metode_bayar.')' : '' }}
                                </span>
                            </td>
                            <td>
                                @if($b->status === 'Menunggu Konfirmasi')
                                    <form action="{{ route('admin.booking.terima', $b->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-terima">✓ Terima</button>
                                    </form>
                                    <form action="{{ route('admin.booking.tolak', $b->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-tolak">✕ Tolak</button>
                                    </form>
                                @endif
                                <a href="https://wa.me/{{ $b->nomor_wa }}" target="_blank" class="btn btn-wa">WhatsApp</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;">Belum ada data booking.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LAPORAN KERUSAKAN -->
    <div class="content-box" id="laporan">
        <div class="content-header"><h2>Daftar Laporan Masuk dari Penghuni</h2></div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>No</th><th>Penghuni</th><th>Kamar</th><th>Jenis</th><th>Keterangan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($laporans as $i => $l)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $l->nama }}</strong></td>
                            <td>{{ $l->kamar }}</td>
                            <td>{{ $l->jenis }}</td>
                            <td>{{ $l->keterangan }}</td>
                            <td><span class="status {{ $l->status === 'Selesai' ? 'badge-selesai' : ($l->status === 'Diproses' ? 'badge-proses' : 'badge-baru') }}">{{ $l->status }}</span></td>
                            <td>
                                <form action="{{ route('admin.laporan.status', $l->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-status">Ubah Status</button>
                                </form>
                                <form action="{{ route('admin.laporan.destroy', $l->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-tolak">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;">Belum ada laporan kerusakan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($role === 'pemilik')
    <div class="content-box" id="pembayaran">
        <div class="content-header"><h2>Data Master Pembayaran Sewa Kost</h2></div>
        <form method="POST" action="{{ route('admin.pembayaran.store') }}" style="margin-bottom:20px;">
            @csrf
            <div class="form-grid">
                <div class="form-group"><label>Nama Penyewa</label><input type="text" name="nama_penyewa" required></div>
                <div class="form-group"><label>Nomor Kamar</label><input type="text" name="kamar" placeholder="Kamar 05" required></div>
                <div class="form-group"><label>Jumlah (Rp)</label><input type="number" name="jumlah" min="1" placeholder="1400000" required></div>
                <div class="form-group"><label>Bulan / Periode</label><input type="text" name="periode" placeholder="Oktober 2026" required></div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status"><option value="Lunas">Lunas</option><option value="Belum Bayar">Belum Bayar</option></select>
                </div>
            </div>
            <button type="submit" class="btn btn-blue">Simpan Data Pembayaran</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead><tr><th>No</th><th>Penyewa</th><th>Kamar</th><th>Periode</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($pembayarans as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $p->nama_penyewa }}</strong></td>
                            <td>{{ $p->kamar }}</td>
                            <td>{{ $p->periode }}</td>
                            <td>Rp{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td><span class="status {{ $p->status === 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">{{ $p->status }}</span></td>
                            <td>
                                <form action="{{ route('admin.pembayaran.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-tolak">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- DATA KAMAR -->
    <div class="content-box" id="kamar">
        <div class="content-header"><h2>Status Kamar</h2></div>
        <form method="POST" action="{{ route('admin.kamar.store') }}" style="margin-bottom:20px;">
            @csrf
            <div class="form-grid">
                <div class="form-group"><label>Nomor Kamar</label><input type="text" name="nomor_kamar" placeholder="Kamar 05" required></div>
                <div class="form-group"><label>Tipe</label><select name="tipe"><option value="Standard">Standard</option><option value="Premium">Premium</option></select></div>
                <div class="form-group"><label>Harga / bulan</label><input type="number" name="harga" value="1400000" required></div>
                <div class="form-group"><label>Status</label><select name="status"><option value="Tersedia">Tersedia</option><option value="Terisi">Terisi</option></select></div>
            </div>
            <button type="submit" class="btn btn-blue">+ Tambah Kamar</button>
        </form>
        <div class="rooms">
            @foreach($kamars as $k)
                <div class="room">
                    <h3>{{ $k->nomor_kamar }}</h3>
                    <p>{{ $k->tipe }} - Rp{{ number_format($k->harga, 0, ',', '.') }} / bulan</p>
                    <form action="{{ route('admin.kamar.toggle', $k->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="status {{ $k->status === 'Tersedia' ? 'status-tersedia' : 'status-terisi' }}" style="border:none;cursor:pointer;">
                            {{ $k->status }} (Klik Ubah)
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</main>
</body>
</html>

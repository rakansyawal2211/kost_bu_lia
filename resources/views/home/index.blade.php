<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kost Ibu Lia Siwalan - Kost Pilihan Anda</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- MODAL LOGIN / REGISTER -->
<div class="login-laporan-overlay" id="loginLaporanModal">
    <div class="login-box">
        <h2 id="authTitle">LOGIN AKUN</h2>
        <p id="authDesc">Silakan masuk untuk mengakses halaman laporan dan riwayat booking.</p>

        <form id="authForm" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" id="authSubmitBtn">Masuk</button>
        </form>

        <div class="toggle-auth">
            <span id="toggleTextMsg">Belum punya akun?</span>
            <span onclick="ubahModeAuth()" id="toggleLinkText" style="color:#1769aa;font-weight:bold;cursor:pointer;">Daftar sekarang</span>
        </div>

        <button type="button" onclick="tutupLoginLaporan()" style="background:#888;margin-top:15px;">Batal</button>
    </div>
</div>

<!-- MODAL PEMBAYARAN -->
<div class="login-laporan-overlay" id="modalPembayaran">
    <div class="login-box">
        <h2>Pembayaran Sewa Kost</h2>
        <p id="infoTagihanModal" style="margin-bottom:15px;color:#333;"></p>

        <form id="formBayarModal" method="POST" action="">
            @csrf
            <div class="form-group">
                <label>Pilih Metode Pembayaran</label>
                <select name="metode_bayar" id="metodePembayaranSelect" onchange="ubahTampilanMetodeBayar()">
                    <option value="Bank">Transfer Bank (BCA / Mandiri)</option>
                    <option value="QRIS">QRIS (Semua E-Wallet & M-Banking)</option>
                </select>
            </div>

            <div id="detailTransferBank" class="payment-detail-box">
                <strong>Rekening Tujuan Transfer:</strong><br>
- <strong>BCA:</strong> 1234567890 (a.n. Ibu Lia)<br>
- <strong>Mandiri:</strong> 0987654321 (a.n. Ibu Lia)<br>
                <small style="color:#555;">Silakan transfer sesuai nominal tagihan kamar.</small>
            </div>

            <div id="detailQRIS" class="payment-detail-box qris-box" style="display:none;">
                <strong>Scan Kode QRIS</strong>
                <div class="qris-placeholder">
                    <span>QRIS KOST BU LIA</span>
                    <small style="font-weight:normal;font-size:11px;">NMID: ID1020304050</small>
                </div>
                <small style="color:#555;">Mendukung GoPay, OVO, DANA, ShopeePay, dan Mobile Banking.</small>
            </div>

            <button type="submit" style="background:#28a745;">✓ Konfirmasi Pembayaran Berhasil</button>
        </form>

        <button type="button" onclick="tutupModalPembayaran()" style="background:#888;margin-top:12px;">Batal</button>
    </div>
</div>

<!-- HEADER -->
<header>
    <h1>KOST IBU LIA</h1>
    <nav>
        <a href="#home">Home</a>
        <a href="#kamar">Kamar</a>
        <a href="#booking">Booking</a>
        <a href="#kontak">Kontak</a>

        @auth
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="nav-btn" style="background:#e67e22;color:white;">
                    {{ auth()->user()->username }} (Logout)
                </button>
            </form>
            <a href="{{ route('laporan.index') }}" class="nav-btn">Laporan Kerusakan</a>
        @else
            <button type="button" class="nav-btn nav-btn-login" onclick="bukaModalAuth()">Login / Daftar</button>
        @endauth
    </nav>
</header>

@if(session('success'))
    <div class="alert-flash alert-success" id="flashAlert">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-flash alert-error" id="flashAlertError">{{ session('error') }}</div>
@endif

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-content">
        <h2>Kost Nyaman, Aman & Strategis</h2>
        <p>Kost nyaman dan fasilitas yang tersedia lengkap.</p>
        <a href="#kamar" class="btn">Lihat Kamar</a>
    </div>
</section>

<!-- KAMAR -->
<section id="kamar">
    <div class="section-title">
        <h2>Pilihan Kamar</h2>
        <p>Pilih kamar sesuai kebutuhan dan budget kamu.</p>
    </div>

    <div class="rooms">
        <div class="room-card">
            <img src="{{ asset('images/kamar_kost.jpg') }}" class="room-image" alt="Kamar Kost Standard">
            <div class="room-info">
                <h3>Kamar Standard</h3>
                <div class="price">Rp1.400.000 <span>/ bulan</span></div>
                <ul class="facilities">
                    <li>Kasur</li><li>Lemari</li><li>Meja belajar</li><li>WiFi</li><li>AC</li><li>Free Laundry</li><li>Kamar Mandi dalam</li>
                </ul>
                <button class="btn" onclick="pilihKamar('Kamar Standard - Rp1.400.000/bulan')">Booking Kamar</button>
            </div>
        </div>

        <div class="room-card">
            <img src="{{ asset('images/kamar_kost.jpg') }}" class="room-image" alt="Kamar Kost Premium">
            <div class="room-info">
                <h3>Kamar Premium</h3>
                <div class="price">Rp1.600.000 <span>/ bulan</span></div>
                <ul class="facilities">
                    <li>Kasur</li><li>Lemari</li><li>Meja belajar</li><li>WiFi</li><li>AC</li><li>Water Heater</li><li>Free Laundry</li><li>Kamar mandi dalam</li>
                </ul>
                <button class="btn" onclick="pilihKamar('Kamar Premium - Rp1.600.000/bulan')">Booking Kamar</button>
            </div>
        </div>
    </div>
</section>

<!-- BOOKING -->
<section class="booking" id="booking">
    <div class="section-title">
        <h2>Booking Kamar</h2>
        <p>Pilih metode booking sesuai kebutuhan kamu.</p>
    </div>

    <div class="booking-container">
        <form id="formBooking" method="POST" action="{{ route('booking.store') }}">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan nama kamu" required>
            </div>
            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="tel" name="nomor_wa" id="nomor" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>Pilih Kamar</label>
                <select name="kamar" id="kamarPilihan" required>
                    <option value="">-- Pilih Kamar --</option>
                    <option value="Kamar Standard - Rp1.400.000/bulan">Kamar Standard - Rp1.400.000/bulan</option>
                    <option value="Kamar Premium - Rp1.600.000/bulan">Kamar Premium - Rp1.600.000/bulan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Mulai Tinggal</label>
                <input type="date" name="tanggal_masuk" id="tanggal" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Pesan Tambahan</label>
                <textarea name="pesan" id="pesan" rows="4" placeholder="Pesan tambahan (opsional)"></textarea>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                @auth
                    <button type="submit" class="submit-btn" style="flex:1;min-width:200px;background:#4baeff;">Booking Langsung</button>
                @else
                    <button type="button" class="submit-btn" style="flex:1;min-width:200px;background:#4baeff;" onclick="bukaModalAuth()">Login untuk Booking Langsung</button>
                @endauth
                <button type="button" class="submit-btn" style="flex:1;min-width:200px;" onclick="bookingWA()">Booking via WhatsApp</button>
            </div>
        </form>
    </div>
</section>

<!-- RIWAYAT BOOKING -->
<section id="riwayatBooking">
    <div class="section-title">
        <h2>Riwayat Booking</h2>
        <p>Riwayat ini menampilkan pemesanan dari akun yang sedang login.</p>
    </div>

    <div class="laporan-box">
        <div class="table-responsive">
            <table class="tabel-laporan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Nomor WhatsApp</th>
                        <th>Kamar</th>
                        <th>Tanggal Masuk</th>
                        <th>Status & Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @guest
                        <tr><td colspan="6" style="text-align:center;padding:20px;">Silakan login terlebih dahulu untuk melihat riwayat booking Anda.</td></tr>
                    @else
                        @forelse($bookings as $i => $b)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $b->nama }}</td>
                                <td>{{ $b->nomor_wa }}</td>
                                <td>{{ $b->kamar }}</td>
                                <td>{{ $b->tanggal_masuk }}</td>
                                <td>
                                    @if($b->status === 'Diterima')
                                        <span class="badge-selesai">Terkonfirmasi</span>
                                        <button type="button" class="btn-bayar"
                                            onclick="bukaModalPembayaran('{{ route('booking.bayar', $b->id) }}', '{{ $b->nama }}', '{{ $b->kamar }}')">
                                            Lanjutkan Pembayaran
                                        </button>
                                    @elseif($b->status === 'Lunas')
                                        <span class="badge-selesai">Lunas ({{ $b->metode_bayar }})</span>
                                    @elseif($b->status === 'Ditolak')
                                        <span class="badge-baru">Ditolak</span>
                                    @else
                                        <span class="badge-proses">{{ $b->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;padding:20px;">Belum ada data booking.</td></tr>
                        @endforelse
                    @endguest
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- KONTAK -->
<section class="contact" id="kontak">
    <h2>Ingin Tanya Dulu?</h2>
    <p>Hubungi kami melalui WhatsApp untuk informasi kamar, fasilitas, atau jadwal survey.</p>
    <a href="https://wa.me/6285855163453" target="_blank" class="whatsapp">Chat WhatsApp</a>
</section>

<footer>© 2026 Kost Ibu Lia. All Rights Reserved.</footer>

<script>
let modeDaftar = false;
function pilihKamar(kamar) {
    document.getElementById('kamarPilihan').value = kamar;
    document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
}
function bukaModalAuth() {
    modeDaftar = false;
    updateAuthUI();
    document.getElementById('loginLaporanModal').style.display = 'flex';
}
function tutupLoginLaporan() {
    document.getElementById('loginLaporanModal').style.display = 'none';
}
function ubahModeAuth() {
    modeDaftar = !modeDaftar;
    updateAuthUI();
}
function updateAuthUI() {
    const form = document.getElementById('authForm');
    if (modeDaftar) {
        form.action = "{{ route('register') }}";
        document.getElementById('authTitle').innerText = "DAFTAR AKUN BARU";
        document.getElementById('authSubmitBtn').innerText = "Daftar Akun";
        document.getElementById('toggleTextMsg').innerText = "Sudah punya akun?";
        document.getElementById('toggleLinkText').innerText = "Masuk di sini";
    } else {
        form.action = "{{ route('login') }}";
        document.getElementById('authTitle').innerText = "LOGIN AKUN";
        document.getElementById('authSubmitBtn').innerText = "Masuk";
        document.getElementById('toggleTextMsg').innerText = "Belum punya akun?";
        document.getElementById('toggleLinkText').innerText = "Daftar sekarang";
    }
}
function bookingWA() {
    const nama = document.getElementById('nama').value;
    const nomor = document.getElementById('nomor').value;
    const kamar = document.getElementById('kamarPilihan').value;
    const tanggal = document.getElementById('tanggal').value;
    const pesan = document.getElementById('pesan').value;
    if (!nama || !nomor || !kamar || !tanggal) return alert('Silakan lengkapi data booking!');
    const teks = `Halo, saya ingin melakukan booking kamar.\n\nNama: ${nama}\nNo. WhatsApp: ${nomor}\nKamar: ${kamar}\nTanggal mulai tinggal: ${tanggal}\nPesan tambahan: ${pesan || '-'}`;
    window.open('https://wa.me/6285855163453?text=' + encodeURIComponent(teks), '_blank');
}
function bukaModalPembayaran(url, nama, kamar) {
    document.getElementById('formBayarModal').action = url;
    document.getElementById('infoTagihanModal').innerHTML = `<strong>${nama}</strong><br>${kamar}`;
    document.getElementById('modalPembayaran').style.display = 'flex';
}
function tutupModalPembayaran() {
    document.getElementById('modalPembayaran').style.display = 'none';
}
function ubahTampilanMetodeBayar() {
    const metode = document.getElementById('metodePembayaranSelect').value;
    document.getElementById('detailTransferBank').style.display = metode === 'Bank' ? 'block' : 'none';
    document.getElementById('detailQRIS').style.display = metode === 'QRIS' ? 'block' : 'none';
}

setTimeout(() => {
    ['flashAlert', 'flashAlertError'].forEach((id) => {
        const flash = document.getElementById(id);
        if (flash) {
            flash.style.transition = 'opacity 0.4s ease';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 400);
        }
    });
}, 4000);
</script>
</body>
</html>
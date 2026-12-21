@extends('layouts.pasien')
@section('title', 'Screening Awal Gigi')
@section('content')

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="chip primary">Asisten screening · tanpa akun</span>
            <h1 style="margin-top:24px">Gigi Anda ditambal atau dicabut? Cek dulu dalam 2 menit.</h1>
            <p class="lead">Jawab gejala yang Anda rasakan. Asisten screening membaca aturan klinik dan memberi rekomendasi awal beserta tingkat urgensinya — lalu Anda bisa langsung mengajukan janji temu.</p>
            <div class="chip-row">
                <span class="chip">±2 menit</span>
                <span class="chip">Tanpa login</span>
                <span class="chip">Rekomendasi + urgensi</span>
                <span class="chip">Bukan diagnosis final</span>
            </div>
            <a class="btn" href="#formulir">Isi data diri</a>
            <a class="btn secondary" href="#cara-kerja">▶ Lihat cara kerja</a>
        </div>
        <div class="preview-card" aria-label="Contoh alur percakapan screening">
            <div class="preview-head">
                <img src="{{ asset('images/logo-gigi.svg') }}" alt="">
                <div><strong>Asisten screening</strong><br><span class="small muted">{{ config('klinik.nama') }}</span></div>
            </div>
            <div class="thread">
                <div class="bubble asisten"><div class="who">Asisten screening</div>Halo, gejala apa yang Anda rasakan pada gigi?</div>
                <div class="bubble pasien"><div class="who">Anda</div>Gusi bengkak dan sakitnya berdenyut sampai ke kepala.</div>
                <div class="context-card">
                    <strong class="small">Gejala terdeteksi</strong>
                    <div class="chip-row" style="margin:12px 0 0">
                        <span class="chip">Gusi bengkak / bernanah</span>
                        <span class="chip">Nyeri berdenyut</span>
                    </div>
                </div>
                <div class="typing" aria-hidden="true"><span></span><span></span><span></span></div>
            </div>
            <p class="small muted" style="margin:16px 0 0">Contoh alur screening — bukan percakapan asli. Hasil sebenarnya mengikuti gejala yang Anda pilih.</p>
        </div>
    </div>
</section>

<section class="section" id="formulir">
    <div class="container split">
        <div class="card">
            <h2>Mulai dari data diri</h2>
            <p class="muted">Data ini dipakai untuk hasil screening dan konfirmasi janji temu lewat WhatsApp.</p>
            <form method="GET" action="{{ route('kuesioner') }}">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input class="input" id="nama" name="nama" value="{{ old('nama') }}" required autocomplete="name" placeholder="Nama sesuai identitas">
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="no_hp">Nomor WhatsApp aktif</label>
                    <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required autocomplete="tel" inputmode="tel" placeholder="Contoh: 0812xxxxxxxx">
                    <div class="helper">Konfirmasi janji temu dikirim ke nomor ini.</div>
                    @error('no_hp')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="alamat">Alamat</label>
                    <textarea class="input" id="alamat" name="alamat" required rows="2" placeholder="Jalan, kelurahan, kota">{{ old('alamat') }}</textarea>
                    @error('alamat')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <button class="btn" type="submit" style="width:100%">Lanjut pilih gejala</button>
                <p class="small muted" style="margin-top:12px">Dengan melanjutkan, Anda memahami hasil screening adalah rekomendasi awal, bukan pengganti pemeriksaan dokter gigi.</p>
            </form>
        </div>
        <div>
            <img class="photo" src="{{ asset('images/pexels-3884101.jpg') }}" alt="Dokter gigi berkonsultasi dengan pasien di klinik (foto ilustrasi layanan)">
            <h2 style="margin-top:32px">Keputusan akhir tetap dari pemeriksaan drg. Margareth</h2>
            <p class="muted">Screening membantu Anda datang dengan gambaran awal. Keputusan tambal atau cabut ditentukan setelah dokter memeriksa gigi Anda secara langsung.</p>
            <ul class="check-list">
                <li>Gejala dibaca dengan aturan klinik yang jelas</li>
                <li>Tingkat urgensi membantu memprioritaskan jadwal</li>
                <li>Hasil dan alasan rekomendasi bisa ditunjukkan saat datang</li>
                <li>Jadwal dikonfirmasi lewat WhatsApp sebelum kunjungan</li>
            </ul>
            <div class="context-card" style="margin-top:24px"><strong>Appointment only.</strong> <span class="muted">Datang sesuai jam janji yang sudah dikonfirmasi.</span></div>
        </div>
    </div>
</section>

<section class="section alt" id="cara-kerja">
    <div class="container">
        <h2>Bagaimana screening ini bekerja?</h2>
        <p class="muted" style="max-width:70ch">Sistem pakar ini memakai metode Forward Chaining: fakta gejala yang Anda pilih dicocokkan dengan aturan klinik satu per satu sampai kesimpulan terbentuk. Bukan tebakan, dan alasannya bisa Anda lihat.</p>
        <div class="grid-3" style="margin-top:40px">
            <div class="card"><span class="badge indigo">1</span><h3 style="margin-top:16px">Ceritakan gejala</h3><p class="muted">Pilih gejala yang Anda rasakan, misalnya ngilu, nyeri kunyah, atau gusi bengkak.</p></div>
            <div class="card"><span class="badge indigo">2</span><h3 style="margin-top:16px">Sistem membaca aturan klinik</h3><p class="muted">Gejala dicocokkan dengan aturan yang disusun bersama dokter gigi menggunakan Forward Chaining.</p></div>
            <div class="card"><span class="badge indigo">3</span><h3 style="margin-top:16px">Baca rekomendasi, lalu ajukan jadwal</h3><p class="muted">Anda menerima rekomendasi awal, tingkat urgensi, dan pilihan jam pemeriksaan.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div>
            <h2>Gejala yang perlu segera diperiksa</h2>
            <p class="muted">Bila Anda merasakan salah satu tanda berikut, jangan menunggu terlalu lama. Screening tetap bisa diisi, tetapi pilih jadwal terdekat dan beri tahu klinik lewat WhatsApp.</p>
            <ul class="check-list danger-list" style="margin-top:24px">
                <li><strong>Gusi bengkak atau benjolan bernanah</strong> — tanda infeksi yang perlu diperiksa langsung.</li>
                <li><strong>Nyeri berdenyut sampai ke kepala</strong> — nyeri berat yang mengganggu tidur dan aktivitas.</li>
                <li><strong>Gigi tinggal sisa akar</strong> — mahkota gigi sudah habis, tidak bisa ditambal.</li>
                <li><strong>Gigi goyang</strong> — penyangga gigi melemah, semakin sulit dipertahankan.</li>
            </ul>
        </div>
        <img class="photo" src="{{ asset('images/pexels-5355705.jpg') }}" alt="Pasien tersenyum saat konsultasi dengan dokter gigi (foto ilustrasi layanan)">
    </div>
</section>

<section class="section alt">
    <div class="container">
        <h2>Ditambal atau dicabut, bedanya apa?</h2>
        <img class="photo" style="min-height:260px;max-height:360px;margin-bottom:24px" src="{{ asset('images/pexels-6627533.jpg') }}" alt="Pemeriksaan gigi oleh dokter gigi (foto ilustrasi layanan)">
        <div class="grid-2">
            <div class="card">
                <span class="badge hijau">Penambalan</span>
                <h3 style="margin-top:16px">Mempertahankan gigi</h3>
                <p class="muted">Bertujuan mempertahankan gigi asli dengan menutup lubang dan mengembalikan bentuk gigi.</p>
                <ul class="check-list">
                    <li>Lubang belum merusak penyangga gigi</li>
                    <li>Ngilu saat dingin atau manis</li>
                    <li>Nyeri ringan saat mengunyah</li>
                </ul>
            </div>
            <div class="card">
                <span class="badge merah">Pencabutan</span>
                <h3 style="margin-top:16px">Mengangkat gigi yang rusak</h3>
                <p class="muted">Dilakukan bila gigi sudah tidak dapat dipertahankan dengan aman.</p>
                <ul class="check-list danger-list">
                    <li>Infeksi atau abses pada gusi</li>
                    <li>Gigi tinggal sisa akar</li>
                    <li>Gigi goyang karena penyangga rusak</li>
                </ul>
            </div>
        </div>
        <p class="small muted" style="margin-top:16px">Perbandingan ini gambaran umum. Keputusan akhir setelah pemeriksaan langsung, termasuk kondisi akar dan jaringan penyangga.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Setelah screening, apa yang terjadi?</h2>
        <div class="grid-3" style="margin-top:40px">
            <div><span class="badge indigo">1</span><h3 style="margin-top:16px">Baca rekomendasi awal</h3><p class="muted">Anda melihat rekomendasi, penjelasan sederhana, dan tingkat urgensi beserta alasannya.</p></div>
            <div><span class="badge indigo">2</span><h3 style="margin-top:16px">Ajukan jadwal</h3><p class="muted">Pilih hari dan jam yang tersedia, lalu lengkapi keterangan singkat sebelum datang.</p></div>
            <div><span class="badge indigo">3</span><h3 style="margin-top:16px">Konfirmasi lewat WhatsApp</h3><p class="muted">Klinik mengonfirmasi jadwal ke nomor WhatsApp Anda. Simpan kode registrasi untuk cek status.</p></div>
        </div>
        <div class="split" style="margin-top:72px">
            <div>
                <h2>Persiapan sebelum datang</h2>
                <ul class="check-list">
                    <li><strong>Bawa kode registrasi</strong> — kode screening membantu klinik menemukan data Anda.</li>
                    <li><strong>Catat obat yang sedang diminum</strong> — termasuk alergi obat, agar dokter dapat mempertimbangkan.</li>
                    <li><strong>Sikat gigi sebelum berangkat</strong> — mulut yang bersih membuat pemeriksaan berjalan lebih nyaman.</li>
                    <li><strong>Datang sesuai jam janji</strong> — bila berhalangan, beri tahu klinik lewat WhatsApp.</li>
                </ul>
            </div>
            <img class="photo" src="{{ asset('images/pexels-3762408.jpg') }}" alt="Senyum sehat setelah perawatan gigi (foto ilustrasi layanan)">
        </div>
    </div>
</section>

<section class="section alt" id="lokasi">
    <div class="container split">
        <div>
            <h2>Lokasi dan jam praktik</h2>
            <img class="photo" style="min-height:260px;margin-bottom:24px" src="{{ asset('images/klinik-interior.jpg') }}" alt="Interior ruang praktik dental (foto ilustrasi layanan)">
            <p><strong>Alamat klinik:</strong> {{ config('klinik.alamat') ?: 'placeholder — menunggu alamat resmi dari klinik' }}</p>
            <p><strong>WhatsApp klinik:</strong> {{ config('klinik.whatsapp') ?: 'placeholder — menunggu nomor resmi dari klinik' }}</p>
            <p class="muted">Senin–Sabtu, 09.00–17.00 (jadwal asumsi awal, menunggu konfirmasi klinik). Kunjungan dengan janji temu, jam praktik dapat berubah sesuai konfirmasi ulang.</p>
        </div>
        <div>
            <h2>Pertanyaan yang sering diajukan</h2>
            <details class="faq"><summary>Apakah hasil ini diagnosis akhir?</summary><p>Bukan. Ini rekomendasi awal berdasarkan gejala yang Anda pilih. Keputusan tambal atau cabut ditentukan setelah pemeriksaan langsung oleh drg. Margareth.</p></details>
            <details class="faq"><summary>Mengapa harus membuat janji dulu?</summary><p>Agar dokter dapat menyiapkan waktu pemeriksaan dan Anda tidak menunggu terlalu lama di klinik.</p></details>
            <details class="faq"><summary>Berapa lama screening-nya?</summary><p>Umumnya sekitar dua menit, tergantung jumlah gejala yang Anda pilih.</p></details>
            <details class="faq"><summary>Data apa yang disimpan?</summary><p>Nama, nomor WhatsApp, alamat, gejala, hasil screening, dan pengajuan jadwal Anda — dipakai untuk keperluan janji temu di klinik ini.</p></details>
        </div>
    </div>
</section>
@endsection

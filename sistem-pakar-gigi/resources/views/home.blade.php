<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Registrasi - Dental Clinic </title>
    <style>
        :root {
            --navy: #12263f;
            --teal: #0f766e;
            --teal-light: #e6f4f1;
            --gray: #64748b;
            --bg: #f1f5f9;
            --border: #cbd5e1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background: var(--bg);
            color: #1e293b;
            line-height: 1.6;
        }
        .topbar {
            background: var(--navy);
            color: #fff;
            padding: 14px 0;
            border-bottom: 4px solid var(--teal);
        }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .topbar .container { display: flex; justify-content: space-between; align-items: center; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 600; letter-spacing: 0.5px; }
        .brand svg { width: 28px; height: 28px; }
        .topbar small { color: #94a3b8; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; }

        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
            margin: 40px auto;
        }
        @media (max-width: 800px) { .main-grid { grid-template-columns: 1fr; } }

        .panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .panel-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--navy);
        }
        .panel-body { padding: 24px 20px; }

        .info-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .info-table td { padding: 8px 0; border-bottom: 1px dashed #e2e8f0; vertical-align: top; }
        .info-table td:first-child { width: 130px; color: var(--gray); font-weight: 600; }
        .info-table tr:last-child td { border-bottom: none; }

        .notice {
            margin-top: 18px;
            background: var(--teal-light);
            border-left: 4px solid var(--teal);
            padding: 12px 14px;
            font-size: 13px;
            color: #115e59;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 6px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 3px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 2px rgba(15,118,110,0.15);
        }
        .btn-primary {
            display: inline-block;
            background: var(--teal);
            color: #fff;
            border: none;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary:hover { background: #0d5f59; }
        .footer-note {
            text-align: center;
            font-size: 12px;
            color: var(--gray);
            margin-top: 30px;
            padding-bottom: 30px;
        }
    </style>
</head>
<body>

        <div class="topbar">
        <div class="container">
            <div class="brand">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="#14b8a6">
                    <path d="M12 2C8.5 2 6 4.5 6 7.5c0 3.5 1.5 6.5 2.5 9.5.5 1.5 1.5 5 2.5 5s1-3 1-5 0-2 0-2 0 0 0 2 0 5 1 5 2-3.5 2.5-5C18.5 14 21 11 21 7.5 21 4.5 18.5 2 15 2c-1 0-2 .5-3 .5S13 2 12 2z"/>
                    <path d="M9 8.5c0-1.5 1.5-2.5 3-2.5s3 1 3 2.5" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <span>Dental Clinic</span>
            </div>
            <small>SISTEM PAKAR KLINIS</small>
        </div>
    </div>

    <div class="container">
        <div class="main-grid">
            <!-- Kiri: Info Klinik -->
            <div>
                <div class="panel">
                    <div class="panel-header">Informasi Praktek</div>
                    <div class="panel-body">
                        <table class="info-table">
                            <tr><td>Dokter</td><td>Drg. Margaretha T. Hutabarat </td></tr>
                            <tr><td>Layanan</td><td>Penambalan (Restorasi) &amp; Pencabutan (Ekstraksi)</td></tr>
                            <tr><td>Jam Praktek</td><td>Senin – Sabtu, 09.00 – 17.00 WIB</td></tr>
                            <tr><td>Alamat</td><td>Jl. Praja VI No.70, RT.5/RW.1, Kby.Lama Sel., Kec. Kebayoran Lama, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12240.</td></tr>
                            <tr><td>Kontak</td><td>0812-9402-325</td></tr>
                        </table>
                        <div class="notice">
                            <strong>Catatan:</strong> Sistem pakar ini merupakan alat bantu <em>screening</em> awal. Hasil akhir tetap merupakan keputusan medis drg. Margareth.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form Registrasi -->
            <div>
                <div class="panel">
                    <div class="panel-header">Registrasi Pasien</div>
                    <div class="panel-body">
                        <form action="{{ url('/konsultasi') }}" method="GET">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" placeholder="Contoh: Julya Rahmah" required>
                            </div>
                            <div class="form-group">
                                <label>Nomor HP / WhatsApp</label>
                                <input type="tel" name="no_hp" placeholder="0812xxxxxxxx" required>
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" rows="2" placeholder="Alamat domisili" required></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Lanjut ke Formulir Gejala →</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-note">© 2026 Dental Drg. Margareth — Sistem Pakar Penentuan Tindakan Gigi</div>
    </div>

</body>
</html>
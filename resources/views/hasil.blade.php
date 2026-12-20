<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pemeriksaan - Dental Drg. Margareth</title>
    <style>
        :root {
            --navy: #12263f;
            --teal: #0f766e;
            --teal-light: #e6f4f1;
            --gray: #64748b;
            --bg: #f1f5f9;
            --border: #cbd5e1;
            --red: #b91c1c;
            --red-light: #fef2f2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: var(--bg); color: #1e293b; line-height: 1.6; }
        .topbar { background: var(--navy); color: #fff; padding: 14px 0; border-bottom: 4px solid var(--teal); }
        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        .topbar .container { display: flex; justify-content: space-between; align-items: center; }
        .brand { font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .brand svg { width: 24px; height: 24px; }

        .sheet { background: #fff; border: 1px solid var(--border); border-radius: 4px; margin: 30px 0; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .sheet-header { padding: 16px 24px; border-bottom: 2px solid var(--navy); display: flex; justify-content: space-between; align-items: center; }
        .sheet-header h1 { font-size: 16px; letter-spacing: 1px; text-transform: uppercase; color: var(--navy); }
        .sheet-header small { font-family: monospace; color: var(--gray); font-size: 12px; }

        .sheet-body { padding: 24px; }
        .data-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; font-size: 13px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px dashed var(--border); }
        .data-grid span strong { color: var(--navy); }
        @media (max-width: 600px) { .data-grid { grid-template-columns: 1fr; } }

        .result-layout { display: grid; grid-template-columns: 180px 1fr; gap: 24px; align-items: start; }
        @media (max-width: 600px) { .result-layout { grid-template-columns: 1fr; text-align: center; } }

        .tooth-box { border: 1px solid var(--border); padding: 16px; text-align: center; background: #f8fafc; border-radius: 4px; }
        .tooth-box svg { width: 110px; height: 110px; }
        .tooth-box p { font-size: 11px; color: var(--gray); margin-top: 6px; }

        .list-gejala { list-style: none; margin-bottom: 20px; }
        .list-gejala li { font-size: 13px; padding: 6px 0; border-bottom: 1px solid #f1f5f9; }
        .badge-kode { font-family: monospace; background: #e2e8f0; color: #334155; padding: 1px 6px; border-radius: 3px; font-size: 11px; margin-right: 6px; }

        .conclusion {
            padding: 18px 20px;
            border-left: 6px solid var(--teal);
            background: var(--teal-light);
        }
        .conclusion.cabut {
            border-left-color: var(--red);
            background: var(--red-light);
        }
        .conclusion .label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); }
        .conclusion .value { font-size: 26px; font-weight: 700; color: var(--teal); margin: 4px 0; }
        .conclusion.cabut .value { color: var(--red); }
        .conclusion .reason { font-size: 12px; color: #475569; }

        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }
        .btn-outline { text-decoration: none; color: var(--gray); border: 1px solid var(--border); padding: 9px 18px; border-radius: 3px; font-size: 13px; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-primary { text-decoration: none; background: var(--navy); color: #fff; padding: 9px 18px; border-radius: 3px; font-size: 13px; }
        .btn-primary:hover { background: #0b1a2e; }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="container">
            <div class="brand">
                <svg viewBox="0 0 24 24" fill="none" stroke="#14b8a6" stroke-width="2">
                    <path d="M12 2C8 2 6 4 6 7c0 4 1 6 2 10 1 3 1 5 2 5s1-2 2-2 1 2 2 2 1-2 2-5c1-4 2-6 2-10 0-3-2-5-6-5z"/>
                </svg>
                <span>Dental Drg. Margareth</span>
            </div>
            <small style="color:#94a3b8; font-size:12px;">Hasil Pemeriksaan</small>
        </div>
    </div>

    <div class="container">
        <div class="sheet">
            <div class="sheet-header">
                <h1>Lembar Hasil Screening</h1>
                <small>REG-{{ date('Ymd') }}-{{ strtoupper(substr(md5($nama ?? 'pasien'), 0, 5)) }}</small>
            </div>
            <div class="sheet-body">

                <div class="data-grid">
                    <span><strong>Nama:</strong> {{ $nama ?? '-' }}</span>
                    <span><strong>Tanggal:</strong> {{ date('d-m-Y H:i') }} WIB</span>
                    <span><strong>No HP:</strong> {{ $no_hp ?? '-' }}</span>
                    <span><strong>Alamat:</strong> {{ $alamat ?? '-' }}</span>
                </div>

                <div class="result-layout">
                    <!-- SVG Gigi -->
                    <div class="tooth-box">
                        @if($keputusanAkhir == 'Pencabutan')
                            <svg viewBox="0 0 100 100" fill="none">
                                <path d="M50 10 C30 10 22 22 22 36 C22 55 28 68 32 82 C35 92 38 96 42 96 C46 96 46 86 50 86 C54 86 54 96 58 96 C62 96 65 92 68 82 C72 68 78 55 78 36 C78 22 70 10 50 10 Z" stroke="#b91c1c" stroke-width="4" fill="#fef2f2"/>
                                <line x1="36" y1="20" x2="64" y2="76" stroke="#b91c1c" stroke-width="3"/>
                                <line x1="64" y1="20" x2="36" y2="76" stroke="#b91c1c" stroke-width="3"/>
                            </svg>
                            <p>Ilustrasi: gigi tidak layak dipertahankan</p>
                        @else
                            <svg viewBox="0 0 100 100" fill="none">
                                <path d="M50 10 C30 10 22 22 22 36 C22 55 28 68 32 82 C35 92 38 96 42 96 C46 96 46 86 50 86 C54 86 54 96 58 96 C62 96 65 92 68 82 C72 68 78 55 78 36 C78 22 70 10 50 10 Z" stroke="#0f766e" stroke-width="4" fill="#e6f4f1"/>
                                <circle cx="50" cy="46" r="10" fill="#0f766e"/>
                                <path d="M44 46 L48 50 L57 41" stroke="#fff" stroke-width="3" fill="none"/>
                            </svg>
                            <p>Ilustrasi: gigi dapat dipertahankan dengan penambalan</p>
                        @endif
                    </div>

                    <!-- Detail -->
                    <div>
                        <h3 style="font-size:13px; text-transform:uppercase; letter-spacing:1px; color:#64748b; margin-bottom:8px;">Gejala Terpilih</h3>
                        <ul class="list-gejala">
                            @foreach($detailGejala as $g)
                            <li><span class="badge-kode">{{ $g->kode_gejala }}</span> {{ $g->nama_gejala }}</li>
                            @endforeach
                        </ul>

                        <div class="conclusion {{ $keputusanAkhir == 'Pencabutan' ? 'cabut' : '' }}">
                            <div class="label">Rekomendasi Tindakan Medis</div>
                            <div class="value">{{ $keputusanAkhir }}</div>
                            <div class="reason">
                                @if($keputusanAkhir == 'Pencabutan')
                                    Berdasarkan gejala yang dipilih, gigi dinyatakan tidak layak dipertahankan dan disarankan untuk dilakukan pencabutan (ekstraksi).
                                @elseif($keputusanAkhir == 'Penambalan')
                                    Berdasarkan gejala yang dipilih, gigi masih layak dipertahankan melalui tindakan penambalan (restorasi).
                                @else
                                    Gejala yang dipilih belum cukup untuk menentukan tindakan. Silakan konsultasikan langsung dengan drg. Margareth.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ url('/konsultasi?nama=' . urlencode($nama ?? '') . '&no_hp=' . urlencode($no_hp ?? '') . '&alamat=' . urlencode($alamat ?? '')) }}" class="btn-outline">← Ulangi Kuesioner</a>
                    <a href="{{ url('/') }}" class="btn-primary">Selesai</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Gejala - Dental Drg. Margareth</title>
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
        body { font-family: 'Segoe UI', Arial, sans-serif; background: var(--bg); color: #1e293b; line-height: 1.6; }
        .topbar { background: var(--navy); color: #fff; padding: 14px 0; border-bottom: 4px solid var(--teal); }
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        .topbar .container { display: flex; justify-content: space-between; align-items: center; }
        .brand { font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .brand svg { width: 24px; height: 24px; }

        .panel { background: #fff; border: 1px solid var(--border); border-radius: 4px; margin: 30px 0; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .panel-header { padding: 14px 20px; border-bottom: 1px solid var(--border); background: #f8fafc; font-weight: 700; font-size: 14px; letter-spacing: 1px; text-transform: uppercase; color: var(--navy); display: flex; justify-content: space-between; }
        .panel-body { padding: 24px 20px; }

        .patient-bar {
            background: var(--teal-light);
            border-left: 4px solid var(--teal);
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 20px;
            color: #115e59;
        }
        .gejala-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            transition: background 0.15s;
        }
        .gejala-item:hover { background: #f8fafc; }
        .gejala-item input[type="checkbox"] { margin-top: 4px; width: 16px; height: 16px; accent-color: var(--teal); }
        .gejala-item label { cursor: pointer; font-size: 14px; }
        .kode { font-family: monospace; background: #e2e8f0; color: #334155; padding: 1px 6px; border-radius: 3px; font-size: 12px; margin-right: 6px; }

        .actions { display: flex; justify-content: space-between; margin-top: 24px; }
        .btn-outline {
            text-decoration: none;
            color: var(--gray);
            border: 1px solid var(--border);
            padding: 10px 18px;
            border-radius: 3px;
            font-size: 14px;
            background: #fff;
        }
        .btn-outline:hover { background: #f8fafc; }
        .btn-primary {
            background: var(--teal); color: #fff; border: none;
            padding: 10px 22px; font-size: 14px; font-weight: 600;
            border-radius: 3px; cursor: pointer;
        }
        .btn-primary:hover { background: #0d5f59; }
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
            <small style="color:#94a3b8; font-size:12px;">Formulir Anamnesis</small>
        </div>
    </div>

    <div class="container">
        <div class="panel">
            <div class="panel-header">
                <span>Formulir Gejala Pasien</span>
                <span id="counter" style="font-weight:400;color:#64748b;font-size:12px;">0 gejala dipilih</span>
            </div>
            <div class="panel-body">
                <div class="patient-bar">
                    Pasien: <strong>{{ request('nama') }}</strong> &nbsp;|&nbsp; No HP: {{ request('no_hp') }}
                </div>

                <form action="{{ url('/proses-diagnosa') }}" method="POST" id="form-gejala">
                    @csrf
                    <input type="hidden" name="nama" value="{{ request('nama') }}">
                    <input type="hidden" name="no_hp" value="{{ request('no_hp') }}">
                    <input type="hidden" name="alamat" value="{{ request('alamat') }}">

                    @foreach($gejalas as $gejala)
                    <div class="gejala-item">
                        <input type="checkbox" name="gejala[]" value="{{ $gejala->kode_gejala }}" id="{{ $gejala->kode_gejala }}" onchange="updateCounter()">
                        <label for="{{ $gejala->kode_gejala }}">
                            <span class="kode">{{ $gejala->kode_gejala }}</span>
                            {{ $gejala->nama_gejala }}
                        </label>
                    </div>
                    @endforeach

                    <div class="actions">
                        <a href="{{ url('/') }}" class="btn-outline">← Kembali</a>
                        <button type="submit" class="btn-primary">Proses Diagnosis →</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateCounter() {
            const checked = document.querySelectorAll('input[name="gejala[]"]:checked').length;
            document.getElementById('counter').innerText = checked + ' gejala dipilih';
        }
    </script>

</body>
</html>
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    /* ---- Kartu statistik atas ---- */
    .sg-stat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:18px; margin-bottom:24px; }
    .sg-sc { position:relative; overflow:hidden; border-radius:20px; padding:20px 22px; color:#fff; display:flex; align-items:center; gap:16px; transition:transform .2s, box-shadow .2s; }
    .sg-sc:hover { transform:translateY(-4px); }
    .sg-sc::before { content:''; position:absolute; right:-28px; top:-28px; width:120px; height:120px; border-radius:50%; background:rgba(255,255,255,.14); }
    .sg-sc::after  { content:''; position:absolute; right:30px; bottom:-46px; width:90px; height:90px; border-radius:50%; background:rgba(255,255,255,.10); }
    .sg-sc-ico { position:relative; z-index:1; flex:0 0 54px; width:54px; height:54px; border-radius:16px; background:rgba(255,255,255,.22); display:flex; align-items:center; justify-content:center; font-size:28px; }
    .sg-sc-body { position:relative; z-index:1; display:flex; flex-direction:column; line-height:1.15; }
    .sg-sc-lbl { font-size:13px; font-weight:600; opacity:.92; letter-spacing:.3px; }
    .sg-sc-val { font-size:34px; font-weight:800; margin:2px 0; }
    .sg-sc-body small { font-size:11.5px; opacity:.85; }
    .sg-sc-indigo { background:linear-gradient(135deg,#6366f1,#3b82f6); box-shadow:0 10px 24px rgba(79,107,237,.32); }
    .sg-sc-rose   { background:linear-gradient(135deg,#fb7185,#e11d48); box-shadow:0 10px 24px rgba(225,29,72,.28); }
    .sg-sc-cyan   { background:linear-gradient(135deg,#22d3ee,#0ea5e9); box-shadow:0 10px 24px rgba(14,165,233,.30); }
    .sg-sc-green  { background:linear-gradient(135deg,#34d399,#16a34a); box-shadow:0 10px 24px rgba(22,163,74,.28); }

    .sg-main { display:grid; grid-template-columns: 1fr 300px; gap:22px; margin-bottom:22px; align-items:start; }
    @media (max-width: 1100px) { .sg-main { grid-template-columns: 1fr; } }

    .sg-card { background:#fff; border-radius:18px; box-shadow:0 4px 18px rgba(17,24,39,.06); padding:22px; }

    .sg-tabs { display:flex; gap:26px; border-bottom:2px solid #e0e7ff; margin-bottom:22px; overflow-x:auto; }
    .sg-tab { background:none; border:none; padding:10px 2px 12px; font-size:15px; color:#9ca3af; cursor:pointer; display:flex; align-items:center; gap:8px; white-space:nowrap; border-bottom:3px solid transparent; margin-bottom:-2px; font-family:inherit; }
    .sg-tab.active { color:#4f6bed; border-bottom-color:#4f6bed; font-weight:600; }
    .sg-badge { background:#fbbf24; color:#111827; font-size:12px; font-weight:700; padding:2px 8px; border-radius:7px; }
    .sg-panel { display:none; }
    .sg-panel.active { display:block; }

    .sg-profile { display:grid; grid-template-columns: 260px 1fr 280px; gap:22px; }
    @media (max-width: 1300px) { .sg-profile { grid-template-columns: 240px 1fr; } .sg-stats { grid-column: 1 / -1; } }
    @media (max-width: 800px) { .sg-profile { grid-template-columns: 1fr; } }

    .sg-idcard { border-radius:16px; overflow:hidden; background:linear-gradient(160deg,#eef2ff,#fff); border:1px solid #e0e7ff; display:flex; flex-direction:column; }
    .sg-idcard .top { flex:1; display:flex; align-items:center; justify-content:center; padding:28px 0 18px; position:relative; min-height:230px; }
    .sg-idcard .vert { position:absolute; left:10px; top:14px; writing-mode:vertical-rl; font-weight:800; letter-spacing:3px; color:#fde68a; font-size:30px; }
    .sg-avatar { width:130px; height:130px; border-radius:50%; background:linear-gradient(135deg,#6366f1,#3b82f6); color:#fff; font-size:44px; font-weight:800; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 22px rgba(79,107,237,.35); }
    .sg-idcard .bottom { background:linear-gradient(135deg,#1e3a8a,#172554); color:#fff; padding:16px 18px; text-align:right; }
    .sg-idcard .bottom b { font-size:17px; display:block; }
    .sg-idcard .bottom small { opacity:.8; font-size:12px; }

    .sg-info { display:grid; grid-template-columns:1fr 1fr; gap:18px 24px; align-content:start; }
    .sg-info .it { display:flex; gap:12px; align-items:flex-start; }
    .sg-info .it i { font-size:26px; color:#94a3b8; }
    .sg-info .it b { display:block; font-size:14px; color:#111827; }
    .sg-info .it span { font-size:14px; color:#6b7280; word-break:break-all; }

    .sg-medals { grid-column:1 / -1; border-top:1px solid #e5e7eb; margin-top:8px; padding-top:18px; display:flex; flex-wrap:wrap; gap:14px; }
    .sg-medal { width:58px; height:58px; border-radius:16px; background:#eef0f4; color:#b6bcc8; display:flex; align-items:center; justify-content:center; font-size:26px; position:relative; }
    .sg-medal.on { background:linear-gradient(135deg,#fde68a,#f59e0b); color:#fff; box-shadow:0 4px 12px rgba(245,158,11,.35); }
    .sg-medal .lock { position:absolute; right:-4px; bottom:-4px; background:#9ca3af; color:#fff; width:20px; height:20px; border-radius:50%; font-size:11px; display:flex; align-items:center; justify-content:center; }

    .sg-stats { display:flex; flex-direction:column; gap:10px; background:#f8faff; border-radius:16px; padding:12px; }
    .sg-stat { display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:12px; border:1px solid transparent; }
    .sg-stat i { font-size:30px; }
    .sg-stat .t { flex:1; border-left:2px solid rgba(0,0,0,.15); padding-left:12px; }
    .sg-stat .t b { display:block; font-size:13px; color:#111827; }
    .sg-stat .t small { font-size:10.5px; color:#9ca3af; }
    .sg-stat .n { text-align:right; font-weight:800; font-size:18px; color:#374151; }
    .sg-stat .n small { display:block; font-size:10px; font-weight:500; color:#9ca3af; }
    .sg-stat.blue { background:linear-gradient(90deg,#eff6ff,#fff); border-color:#dbeafe; } .sg-stat.blue i { color:#2563eb; }
    .sg-stat.pink { background:linear-gradient(90deg,#fdf2f8,#fff); border-color:#fce7f3; } .sg-stat.pink i { color:#ec4899; }
    .sg-stat.orange { background:linear-gradient(90deg,#fff7ed,#fff); border-color:#ffedd5; } .sg-stat.orange i { color:#f97316; }
    .sg-stat.violet { background:linear-gradient(90deg,#f5f3ff,#fff); border-color:#ede9fe; } .sg-stat.violet i { color:#7c3aed; }

    .sg-tiles { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .sg-tile { border-radius:18px; color:#fff; text-decoration:none; padding:18px 10px 14px; min-height:120px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; font-weight:700; font-size:14px; text-align:center; position:relative; box-shadow:0 8px 20px rgba(0,0,0,.12); transition:transform .15s; }
    .sg-tile:hover { transform:translateY(-3px); color:#fff; }
    .sg-tile .circ { width:56px; height:56px; border-radius:50%; background:rgba(255,255,255,.28); display:flex; align-items:center; justify-content:center; font-size:28px; }
    .sg-tile .dots { position:absolute; top:8px; right:12px; letter-spacing:2px; opacity:.6; font-size:10px; }
    .sg-tile.teal { background:linear-gradient(135deg,#34d399,#14b8a6); }
    .sg-tile.green { background:linear-gradient(135deg,#4ade80,#16a34a); }
    .sg-tile.red { background:linear-gradient(135deg,#fb7185,#e11d48); }
    .sg-tile.blue { background:linear-gradient(135deg,#60a5fa,#2563eb); }
    .sg-empty { text-align:center; color:#9ca3af; font-size:13px; padding:10px 0 4px; grid-column:1 / -1; }

    .sg-cal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
    .sg-cal-head h2 { margin:0; font-size:26px; font-weight:800; color:#1f2937; }
    .sg-btn { border:none; border-radius:8px; background:#1e293b; color:#fff; padding:10px 14px; cursor:pointer; font-family:inherit; font-size:14px; }
    .sg-btn.grey { background:#9ca3af; }
    .sg-legend { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-bottom:18px; }
    .sg-pill { color:#fff; padding:8px 18px; border-radius:999px; font-weight:700; font-size:14px; }
    .sg-grid { display:grid; grid-template-columns:repeat(7,1fr); border-top:1px solid #e5e7eb; border-left:1px solid #e5e7eb; }
    .sg-dow { padding:10px; text-align:center; font-weight:700; font-size:13px; color:#6b7280; border-right:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb; background:#f9fafb; }
    .sg-day { min-height:92px; padding:6px 8px; border-right:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb; font-size:13px; color:#374151; }
    .sg-day.today .num { background:#4f6bed; color:#fff; border-radius:50%; width:24px; height:24px; display:inline-flex; align-items:center; justify-content:center; }
    .sg-day.blank { background:#fafafa; }
    .sg-ev { display:block; margin-top:4px; color:#fff; font-size:11px; padding:2px 6px; border-radius:6px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .c-konsul { background:#3b82f6; } .c-valid { background:#14b8a6; } .c-penyuluhan { background:#7c3aed; }
    .c-pelatihan { background:#f59e0b; } .c-update { background:#f43f5e; } .c-backup { background:#1e293b; }

    /* ---- Tabel & tab user ---- */
    .sg-table { width:100%; border-collapse:collapse; font-size:13.5px; }
    .sg-table th { text-align:left; padding:8px 12px; font-weight:600; color:#6b7280; font-size:12px; border-bottom:1px solid #e5e7eb; }
    .sg-table td { padding:12px; border-bottom:1px solid #f3f4f6; }
    .sg-table tbody tr:hover { background:#f8faff; }
    .sg-status { padding:3px 10px; border-radius:20px; font-size:12px; font-weight:500; }
    .sg-user { display:flex; align-items:center; gap:12px; }
    .sg-user-av { flex:0 0 38px; width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,#6366f1,#3b82f6); color:#fff; font-weight:700; font-size:14px; display:flex; align-items:center; justify-content:center; }
    .sg-user b { display:block; font-size:14px; color:#111827; }
    .sg-user small, .sg-sub small { display:block; font-size:12px; color:#9ca3af; }
    .sg-rolepill { padding:4px 12px; border-radius:999px; font-size:12px; font-weight:600; }

    /* ---- Tab aturan JIKA-MAKA ---- */
    .sg-rules { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:16px; }
    .sg-rule { border:1px solid #e5e7eb; border-radius:14px; overflow:hidden; background:#fff; }
    .sg-rule-head { background:linear-gradient(135deg,#fff1f2,#fff); border-bottom:1px solid #fee2e2; padding:12px 16px; display:flex; align-items:center; gap:10px; }
    .sg-rule-head .kw { background:#e11d48; color:#fff; font-size:11px; font-weight:800; padding:3px 9px; border-radius:6px; letter-spacing:.5px; }
    .sg-rule-head b { font-size:14px; color:#111827; }
    .sg-rule-head small { color:#9ca3af; font-size:12px; }
    .sg-rule-row { display:flex; align-items:center; gap:10px; padding:9px 16px; border-bottom:1px solid #f3f4f6; font-size:13px; }
    .sg-rule-row:last-child { border-bottom:none; }
    .sg-rule-row .kw { background:#dbeafe; color:#1d4ed8; font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:6px; }
    .sg-rule-row .nm { flex:1; color:#374151; }
    .sg-rule-row .nm small { color:#9ca3af; margin-right:4px; }
    .sg-cf { width:92px; }
    .sg-cf .bar { height:6px; border-radius:99px; background:#eef0f4; overflow:hidden; }
    .sg-cf .bar i { display:block; height:100%; border-radius:99px; background:linear-gradient(90deg,#34d399,#16a34a); }
    .sg-cf .bar i.neg { background:linear-gradient(90deg,#fb7185,#e11d48); }
    .sg-cf span { display:block; text-align:right; font-size:11.5px; font-weight:700; color:#374151; margin-top:3px; }
    .sg-note { background:#f8faff; border:1px dashed #c7d2fe; border-radius:12px; padding:14px 16px; font-size:13px; color:#4b5563; margin-bottom:16px; }
</style>

{{-- ============ KARTU STATISTIK ATAS ============ --}}
<div class="sg-stat-grid">
    @foreach([
        ['Total User', 'ti-users',        'akun terdaftar',         $totalUsers,    'indigo'],
        ['Penyakit',   'ti-virus',        'data penyakit',          $totalPenyakit, 'rose'],
        ['Gejala',     'ti-stethoscope',  'data gejala',            $totalGejala,   'cyan'],
        ['Aturan',     'ti-database',     'relasi penyakit-gejala', $totalAturan,   'green'],
    ] as $c)
    <div class="sg-sc sg-sc-{{ $c[4] }}">
        <div class="sg-sc-ico"><i class="ti {{ $c[1] }}"></i></div>
        <div class="sg-sc-body">
            <span class="sg-sc-lbl">{{ $c[0] }}</span>
            <b class="sg-sc-val">{{ number_format($c[3]) }}</b>
            <small>{{ $c[2] }}</small>
        </div>
    </div>
    @endforeach
</div>

@php
    $hakAkses  = $isAdmin ? 'Penuh' : 'Terbatas';
    $bergabung = !empty($profil->created_at)
        ? \Carbon\Carbon::parse($profil->created_at)->locale('id')->translatedFormat('F Y')
        : '-';
@endphp

{{-- ============ KARTU UTAMA + SHORTCUT ============ --}}
<div class="sg-main">

    <div class="sg-card">
        <div class="sg-tabs">
            <button class="sg-tab active" data-tab="profil"><i class="ti ti-user"></i> Profil</button>
            <button class="sg-tab" data-tab="users"><i class="ti ti-users"></i> User Terbaru <span class="sg-badge">{{ $userTerbaru->count() }}</span></button>
            <button class="sg-tab" data-tab="tinjau"><i class="ti ti-alert-triangle"></i> Perlu Ditinjau <span class="sg-badge">{{ $perluDitinjau->count() }}</span></button>
            <button class="sg-tab" data-tab="aturan"><i class="ti ti-list-check"></i> Aturan <span class="sg-badge">{{ $totalAturan }}</span></button>
        </div>

        {{-- ===== TAB PROFIL ===== --}}
        <div class="sg-panel active" id="tab-profil">
            <div class="sg-profile">
                <div class="sg-idcard">
                    <div class="top">
                        <div class="vert">{{ $isAdmin ? 'ADMIN' : strtoupper($roleLabel) }}</div>
                        <div class="sg-avatar">{{ $inisial }}</div>
                    </div>
                    <div class="bottom">
                        <b>{{ $namaUser }}</b>
                        <small>{{ $roleLabel }}</small>
                    </div>
                </div>

                <div class="sg-info">
                    <div class="it"><i class="ti ti-building-hospital"></i><div><b>Instansi</b><span>{{ $profil->instansi ?? '-' }}</span></div></div>
                    <div class="it"><i class="ti ti-id-badge-2"></i><div><b>Jabatan</b><span>{{ $profil->jabatan ?? '-' }}</span></div></div>
                    <div class="it"><i class="ti ti-mail"></i><div><b>Email</b><span>{{ $profil->email_users ?? '-' }}</span></div></div>
                    <div class="it"><i class="ti ti-phone"></i><div><b>No. HP</b><span>{{ $profil->no_hp ?? '-' }}</span></div></div>
                    <div class="it"><i class="ti ti-map-pin"></i><div><b>Wilayah</b><span>{{ $profil->wilayah ?? '-' }}</span></div></div>
                    <div class="it"><i class="ti ti-user-shield"></i><div><b>Role</b><span>{{ $roleLabel }}</span></div></div>
                    <div class="it"><i class="ti ti-shield-check"></i><div><b>Hak Akses</b><span>{{ $hakAkses }}</span></div></div>
                    <div class="it"><i class="ti ti-calendar-event"></i><div><b>Bergabung</b><span>{{ $bergabung }}</span></div></div>

                    <div class="sg-medals">
                        @for($i = 0; $i < 10; $i++)
                            <div class="sg-medal {{ $i < 3 ? 'on' : '' }}">
                                <i class="ti {{ $i < 3 ? 'ti-award' : 'ti-help' }}"></i>
                                @if($i >= 3)<span class="lock"><i class="ti ti-lock"></i></span>@endif
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- Angka di bawah masih contoh, akan diganti data asli --}}
                <div class="sg-stats">
                    <div class="sg-stat blue"><i class="ti ti-calendar-check"></i><div class="t"><b>Konsultasi</b><small>Hari ini</small></div><div class="n">8<small>Kasus</small></div></div>
                    <div class="sg-stat pink"><i class="ti ti-clock"></i><div class="t"><b>Diproses</b><small>Menunggu hasil</small></div><div class="n">13<small>Kasus</small></div></div>
                    <div class="sg-stat orange"><i class="ti ti-circle-check"></i><div class="t"><b>Selesai</b><small>Bulan ini</small></div><div class="n">115<small>Kasus</small></div></div>
                    <div class="sg-stat violet"><i class="ti ti-alert-triangle"></i><div class="t"><b>Perlu Validasi</b><small>Oleh pakar</small></div><div class="n">4<small>Kasus</small></div></div>
                </div>
            </div>
        </div>

        {{-- ===== TAB USER TERBARU (30 hari terakhir) ===== --}}
        <div class="sg-panel" id="tab-users">
            <div class="sg-note"><i class="ti ti-info-circle"></i> Akun yang dibuat dalam <b>30 hari terakhir</b>.</div>
            <table class="sg-table">
                <thead><tr><th>Pengguna</th><th>Role</th><th>Jabatan / Instansi</th><th>Status</th><th>Bergabung</th></tr></thead>
                <tbody>
                @forelse($userTerbaru as $u)
                    @php
                        $rl    = $roleMap[(int) $u->role_users] ?? '-';
                        $rc    = [2 => ['#ede9fe','#6d28d9'], 1 => ['#dbeafe','#1d4ed8'], 0 => ['#f3f4f6','#4b5563']][(int) $u->role_users] ?? ['#f3f4f6','#6b7280'];
                        $aktif = $u->status === 'active';
                        $ini   = collect(explode(' ', trim($u->nm_users)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        $gabung = !empty($u->created_at) ? \Carbon\Carbon::parse($u->created_at)->locale('id')->translatedFormat('d M Y') : '-';
                    @endphp
                    <tr>
                        <td>
                            <div class="sg-user">
                                <span class="sg-user-av">{{ $ini }}</span>
                                <div><b>{{ $u->nm_users }}</b><small>{{ $u->email_users }}</small></div>
                            </div>
                        </td>
                        <td><span class="sg-rolepill" style="background:{{ $rc[0] }};color:{{ $rc[1] }}">{{ $rl }}</span></td>
                        <td class="sg-sub" style="color:#374151">{{ $u->jabatan ?? '-' }}<small>{{ $u->instansi ?? '-' }}</small></td>
                        <td>
                            <span class="sg-status" style="background:{{ $aktif ? '#dcfce7' : '#f3f4f6' }};color:{{ $aktif ? '#15803d' : '#6b7280' }}">
                                {{ $aktif ? 'Aktif' : ucfirst($u->status) }}
                            </span>
                        </td>
                        <td style="color:#6b7280">{{ $gabung }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:#9ca3af;padding:28px">Belum ada user baru dalam 30 hari terakhir.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div style="text-align:right;margin-top:14px">
                <a href="{{ route('administrator.useraccess') }}" style="font-size:13px;color:#5b6af8;text-decoration:none;">Lihat semua user →</a>
            </div>
        </div>

        {{-- ===== TAB PERLU DITINJAU ===== --}}
        <div class="sg-panel" id="tab-tinjau">
            <div class="sg-note">
                <i class="ti ti-info-circle"></i>
                Hasil diagnosa dengan keyakinan <b>&ge; {{ $ambangTinjau }}%</b> yang belum diputuskan akan muncul di sini.
                Admin dan pakar melihat semua hasil, peternak hanya melihat hasil miliknya sendiri.
            </div>

            @if($perluDitinjau->isEmpty())
                <div class="sg-empty" style="padding:36px 0"><i class="ti ti-circle-check" style="font-size:34px;display:block;margin-bottom:6px;color:#16a34a"></i>Tidak ada hasil yang perlu ditinjau.</div>
            @endif
        </div>

        {{-- ===== TAB ATURAN (JIKA - MAKA) ===== --}}
        <div class="sg-panel" id="tab-aturan">
            <div class="sg-note"><i class="ti ti-info-circle"></i> Basis aturan diambil dari relasi penyakit-gejala. Nilai <b>CF</b> adalah keyakinan pakar (0 &ndash; 1).</div>

            <div class="sg-rules">
                @forelse($aturan as $penyakitId => $baris)
                    @php $p = $baris->first(); @endphp
                    <div class="sg-rule">
                        <div class="sg-rule-head">
                            <span class="kw">MAKA</span>
                            <div>
                                <b>{{ $p->nm_penyakit }}</b><br>
                                <small>{{ $p->code_penyakit }} &middot; {{ $baris->count() }} gejala</small>
                            </div>
                        </div>
                        @foreach($baris as $r)
                            @php
                                $cf  = (float) $r->cf_pakar;
                                $lbr = min(100, abs($cf) * 100);
                            @endphp
                            <div class="sg-rule-row">
                                <span class="kw">JIKA</span>
                                <div class="nm"><small>{{ $r->code_gejala }}</small>{{ $r->nm_gejala }}</div>
                                <div class="sg-cf">
                                    <div class="bar"><i class="{{ $cf < 0 ? 'neg' : '' }}" style="width:{{ $lbr }}%"></i></div>
                                    <span>CF {{ number_format($cf, 2, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="sg-empty" style="padding:36px 0;grid-column:1 / -1">
                        Belum ada aturan. Atur relasi penyakit-gejala di menu
                        <a href="{{ route('pengetahuan.relasi.index') }}" style="color:#4f6bed;text-decoration:none">Relasi</a>.
                    </div>
                @endforelse
            </div>

            <div style="text-align:right;margin-top:14px">
                <a href="{{ route('pengetahuan.relasi.index') }}" style="font-size:13px;color:#5b6af8;text-decoration:none;">Kelola aturan →</a>
            </div>
        </div>
    </div>

    {{-- SHORTCUT TILES --}}
    <div class="sg-tiles">
        <a href="{{ route('konsultasi.baru') }}" class="sg-tile teal"><span class="dots">⋮⋮⋮</span><div class="circ"><i class="ti ti-stethoscope"></i></div>Konsultasi Baru</a>
        <a href="{{ route('pengetahuan.penyakit.index') }}" class="sg-tile red"><span class="dots">⋮⋮⋮</span><div class="circ"><i class="ti ti-virus"></i></div>Data Penyakit</a>
        <a href="{{ route('pengetahuan.relasi.index') }}" class="sg-tile green"><span class="dots">⋮⋮⋮</span><div class="circ"><i class="ti ti-database"></i></div>Basis Pengetahuan</a>
        <a href="{{ route('laporan.bulanan') }}" class="sg-tile blue"><span class="dots">⋮⋮⋮</span><div class="circ"><i class="ti ti-report-analytics"></i></div>Laporan</a>
        <div class="sg-empty"><i class="ti ti-settings" style="font-size:28px;display:block;margin-bottom:4px"></i>Belum ada shortcut tambahan.<br><a href="#" style="color:#4f6bed;text-decoration:none">Atur di Profil</a></div>
    </div>
</div>

{{-- ============ KALENDER (contoh agenda) ============ --}}
@php
    $now    = now()->locale('id');
    $start  = $now->copy()->startOfMonth();
    $offset = $start->dayOfWeekIso - 1;      // Senin = 0
    $total  = $now->daysInMonth;
    $events = [
        3  => [['c-konsul','Konsultasi PMK']],
        7  => [['c-valid','Validasi pakar']],
        12 => [['c-penyuluhan','Penyuluhan']],
        15 => [['c-pelatihan','Pelatihan pakar'], ['c-konsul','Konsultasi']],
        20 => [['c-update','Update aturan']],
        24 => [['c-konsul','3 konsultasi']],
        27 => [['c-backup','Backup data']],
    ];
@endphp

<div class="sg-card">
    <div class="sg-cal-head">
        <div style="display:flex;gap:6px">
            <button class="sg-btn"><i class="ti ti-chevron-left"></i></button>
            <button class="sg-btn"><i class="ti ti-chevron-right"></i></button>
            <button class="sg-btn grey">hari ini</button>
        </div>
        <h2>{{ $now->translatedFormat('F Y') }}</h2>
        <div style="display:flex;gap:6px">
            <button class="sg-btn">Tambah Agenda</button>
            <button class="sg-btn"><i class="ti ti-refresh"></i></button>
        </div>
    </div>

    <div class="sg-legend">
        <span class="sg-pill c-konsul">Konsultasi</span>
        <span class="sg-pill c-valid">Validasi</span>
        <span class="sg-pill c-penyuluhan">Penyuluhan</span>
        <span class="sg-pill c-pelatihan">Pelatihan</span>
        <span class="sg-pill c-update">Update Aturan</span>
        <span class="sg-pill c-backup">Backup</span>
    </div>

    <div class="sg-grid">
        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
            <div class="sg-dow">{{ $d }}</div>
        @endforeach

        @for($i = 0; $i < $offset; $i++)
            <div class="sg-day blank"></div>
        @endfor

        @for($d = 1; $d <= $total; $d++)
            <div class="sg-day {{ $d === $now->day ? 'today' : '' }}">
                <span class="num">{{ $d }}</span>
                @foreach($events[$d] ?? [] as $ev)
                    <span class="sg-ev {{ $ev[0] }}">{{ $ev[1] }}</span>
                @endforeach
            </div>
        @endfor
    </div>
</div>

<script>
    document.querySelectorAll('.sg-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.sg-tab').forEach(function (b) { b.classList.remove('active'); });
            document.querySelectorAll('.sg-panel').forEach(function (p) { p.classList.remove('active'); });
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });
</script>

@endsection
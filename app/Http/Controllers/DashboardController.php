<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    // ========= Arti angka tb_users.role_users (sama dengan form User Access) =========
    private const ROLE_USER   = 0;   // Users (peternak)
    private const ROLE_DOKTER = 1;   // Dokter / pakar
    private const ROLE_ADMIN  = 2;   // Admin

    private const ROLE_LABEL = [
        0 => 'Users',
        1 => 'Dokter',
        2 => 'Administrator',
    ];

    // Hasil diagnosa dengan keyakinan >= angka ini masuk "Perlu Ditinjau" (persen)
    private const AMBANG_TINJAU = 50;
    // =================================================================

    public function index()
    {
        // ---- Kartu statistik atas ----
        $totalUsers    = DB::table('tb_users')->count();     // semua role jadi satu
        $totalPenyakit = DB::table('tb_penyakit')->count();
        $totalGejala   = DB::table('tb_gejala')->count();
        $totalAturan   = DB::table('tb_relasi')->count();    // 1 baris = 1 aturan penyakit-gejala

        // ---- Tab User Terbaru: akun yang dibuat 1 bulan terakhir ----
        $kolom = ['nm_users', 'email_users', 'role_users', 'status', 'created_at'];
        foreach (['jabatan', 'instansi'] as $k) {
            if (Schema::hasColumn('tb_users', $k)) {
                $kolom[] = $k;
            }
        }

        $userTerbaru = DB::table('tb_users')
            ->select($kolom)
            ->where('created_at', '>=', now()->subMonth())
            ->orderByDesc('created_at')
            ->get();

        // ---- Tab Aturan: JIKA gejala MAKA penyakit (dari tb_relasi) ----
        $aturan = DB::table('tb_relasi as r')
            ->join('tb_penyakit as p', 'p.id', '=', 'r.penyakit_id')
            ->join('tb_gejala as g', 'g.id', '=', 'r.gejala_id')
            ->select(
                'p.id as penyakit_id', 'p.code_penyakit', 'p.nm_penyakit',
                'g.code_gejala', 'g.nm_gejala', 'r.cf_pakar'
            )
            ->orderBy('p.code_penyakit')
            ->orderBy('g.code_gejala')
            ->get()
            ->groupBy('penyakit_id');

        // ---- Profil user yang login ----
        // CheckSession memakai key 'user'. Bentuk isinya belum pasti
        // (array / object / string), jadi dicari lewat id, email, atau nama.
        $profil = $this->cariProfil(session('user'));

        if ($profil) {
            $namaUser = $profil->nm_users;
        } else {
            $s = session('user');
            if (is_array($s) || is_object($s)) {
                $s = json_decode(json_encode($s), true) ?: [];
                $namaUser = $s['nm_users'] ?? $s['nama'] ?? $s['name'] ?? 'Administrator';
            } else {
                $namaUser = $s ?: 'Administrator';
            }
        }

        $inisial = collect(explode(' ', trim((string) $namaUser)))
            ->filter()
            ->take(2)
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');

        $roleAngka = (int) ($profil->role_users ?? self::ROLE_ADMIN);
        $roleLabel = self::ROLE_LABEL[$roleAngka] ?? 'Administrator';
        $isAdmin   = $roleAngka === self::ROLE_ADMIN;
        $roleMap   = self::ROLE_LABEL;

        // ---- Tab Perlu Ditinjau ----
        $ambangTinjau  = self::AMBANG_TINJAU;
        $perluDitinjau = $this->ambilPerluDitinjau($roleAngka, $profil);

        return view('pages.dashboard', compact(
            'totalUsers',
            'totalPenyakit',
            'totalGejala',
            'totalAturan',
            'userTerbaru',
            'aturan',
            'profil',
            'namaUser',
            'inisial',
            'roleLabel',
            'isAdmin',
            'roleMap',
            'ambangTinjau',
            'perluDitinjau'
        ));
    }

    /**
     * Daftar hasil diagnosa yang perlu ditinjau.
     *
     * Aturan akses:
     *  - Admin & Pakar : semua hasil dengan keyakinan >= AMBANG_TINJAU
     *                    yang belum diputuskan (belum ditandai sakit / diabaikan)
     *  - Peternak      : hanya hasil miliknya sendiri
     *
     * TODO: sambungkan ke tabel hasil konsultasi. Struktur tabelnya belum
     * dikirim, jadi sementara mengembalikan koleksi kosong.
     */
    private function ambilPerluDitinjau(int $roleAngka, $profil)
    {
        return collect();
    }

    /**
     * Cari baris tb_users dari isi session('user').
     */
    private function cariProfil($s)
    {
        if (empty($s)) {
            return null;
        }

        $q = DB::table('tb_users');

        if (is_array($s) || is_object($s)) {
            $s = json_decode(json_encode($s), true) ?: [];

            $id    = $s['id_users'] ?? $s['id'] ?? null;
            $email = $s['email_users'] ?? $s['email'] ?? null;
            $nama  = $s['nm_users'] ?? $s['nama'] ?? $s['name'] ?? null;

            if ($id) {
                $q->where('id_users', $id);
            } elseif ($email) {
                $q->where('email_users', $email);
            } elseif ($nama) {
                $q->where('nm_users', $nama);
            } else {
                return null;
            }
        } else {
            // session('user') berisi string tunggal (id, email, atau nama)
            $q->where(function ($w) use ($s) {
                $w->where('id_users', $s)
                  ->orWhere('email_users', $s)
                  ->orWhere('nm_users', $s);
            });
        }

        return $q->first();
    }
}
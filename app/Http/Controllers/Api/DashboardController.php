<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Hitung Statistik Pengajuan
        $totalPengajuan = $user->loanRequests()->count();
        $menungguPersetujuan = $user->loanRequests()->where('status', 'pending')->count();
        $pengajuanDisetujui = $user->loanRequests()->where('status', 'approved')->count();

        // 2. Cek Peminjaman Aktif untuk Peringatan Tenggat Waktu
        $activeLoans = $user->loanRequests()
            ->where('status', 'approved')
            ->whereHas('loan', function ($query) {
                $query->where('status', 'on_loan');
            })
            ->with('loan')
            ->get();

        $activeLoanData = null;
        if ($activeLoans->count() > 0) {
            $firstLoan = $activeLoans->first();
            if ($firstLoan->loan && $firstLoan->loan->tanggal_jatuh_tempo) {
                $activeLoanData = [
                    'nama_lengkap' => $firstLoan->nama_lengkap,
                    'tanggal_jatuh_tempo' => $firstLoan->loan->tanggal_jatuh_tempo,
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_pengajuan' => $totalPengajuan,
                'menunggu_persetujuan' => $menungguPersetujuan,
                'pengajuan_disetujui' => $pengajuanDisetujui,
                'active_loan' => $activeLoanData
            ]
        ], 200);
    }
}

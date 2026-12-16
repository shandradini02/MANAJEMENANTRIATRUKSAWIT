<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\ModelSopir;
use App\Models\ModelTruk;
use App\Models\ModelLokasi;
use App\Models\ModelTimbangan;
use App\Models\ModelBongkar;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ControllerLaporan 
{
    /**
     * HALAMAN LAPORAN PEGAWAI
     */
    public function index(Request $request)
    {
        [$tanggalMulai, $tanggalSelesai] = $this->getPeriode($request);

        $data = $this->getData($tanggalMulai, $tanggalSelesai);

        $statistik = $this->getStatistik($data);

        return view(
            'pegawai.laporan.index',
            compact(
                'data',
                'statistik',
                'tanggalMulai',
                'tanggalSelesai'
            )
        );
    }

    /**
     * CETAK LAPORAN
     */
    public function cetak(Request $request)
    {
        [$tanggalMulai, $tanggalSelesai] = $this->getPeriode($request);

        $data = $this->getData($tanggalMulai, $tanggalSelesai);

        $statistik = $this->getStatistik($data);

        return view(
            'pegawai.laporan.cetak',
            compact(
                'data',
                'statistik',
                'tanggalMulai',
                'tanggalSelesai'
            )
        );
    }

    /**
     * PERIODE LAPORAN
     */
    private function getPeriode(Request $request): array
    {
        $tanggalMulai = $request->input(
            'tanggal_mulai',
            now()->startOfMonth()->toDateString()
        );

        $tanggalSelesai = $request->input(
            'tanggal_selesai',
            now()->toDateString()
        );

        if ($tanggalMulai > $tanggalSelesai) {
            [$tanggalMulai, $tanggalSelesai] = [
                $tanggalSelesai,
                $tanggalMulai
            ];
        }

        return [
            $tanggalMulai,
            $tanggalSelesai
        ];
    }

    /**
     * AMBIL DATA LAPORAN
     */
    private function getData(
        string $tanggalMulai,
        string $tanggalSelesai
    ): Collection {
        // Menggunakan relasi Eloquent dengan nama model yang sesuai folder Anda
        return Antrian::query()
            ->with([
                'sopir',
                'truk',
                'lokasi',
                'timbangan',
                'bongkar',
            ])
            ->whereBetween('tanggal', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();
    }

    /**
     * STATISTIK LAPORAN
     */
    private function getStatistik($data): array
    {
        return [
            'total' => $data->count(),

            'menunggu' => $data
                ->where('status', 'menunggu')
                ->count(),

            'dipanggil' => $data
                ->where('status', 'dipanggil')
                ->count(),

            'ditimbang' => $data
                ->where('status', 'ditimbang')
                ->count(),

            'bongkar' => $data
                ->where('status', 'bongkar')
                ->count(),

            'selesai' => $data
                ->where('status', 'selesai')
                ->count(),

            'berat_bersih' => $data->sum(function ($item) {
                return optional($item->timbangan)->berat_bersih ?? 0;
            }),
        ];
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\JatahCuti;
use App\Models\Cuti;
use App\Models\ApprovalCuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class JatahCutiController extends Controller
{
    /**
     * Mengurangi jatah cuti secara otomatis setelah cuti disetujui
     * Flow: sisa_cuti_N2 → sisa_cuti_N1 → sisa_cuti
     * 
     * @param int $cutiId ID dari cuti yang disetujui
     * @return array Result dengan status dan pesan
     */
     public function kurangiJatahCuti($cutiId)
    {
        try {
            DB::beginTransaction();
            $cuti = Cuti::findOrFail($cutiId);
            
            if (!$this->isAllApprovalsApproved($cutiId)) {
                return ['success' => false, 'message' => 'Tidak semua approval telah disetujui'];
            }
            if ($cuti->status === 'disetujui' && $cuti->jatah_dikurangi === true) {
                return ['success' => false, 'message' => 'Jatah cuti untuk pengajuan ini sudah dikurangi'];
            }

            $tahunCuti = date('Y', strtotime($cuti->tanggal_mulai));
            $jatahCuti = JatahCuti::where('nip', $cuti->nip)->where('tahun', $tahunCuti)->first();
            if (!$jatahCuti) {
                $jatahCuti = $this->createDefaultJatahCuti($cuti->nip, $tahunCuti);
            }

            // Logika untuk cuti sakit/melahirkan (tidak diubah)
            if (in_array($cuti->jenis_cuti, ['sakit', 'melahirkan'])) {
                $cuti->update(['status' => 'disetujui', 'jatah_dikurangi' => false]);
                DB::commit();
                return ['success' => true, 'message' => 'Cuti disetujui tanpa mengurangi jatah.'];
            }

            // Logika untuk cuti besar (tidak diubah)
            if ($cuti->jenis_cuti === 'besar') {
                 $totalSisaCuti = $jatahCuti->sisa_cuti_N2 + $jatahCuti->sisa_cuti_N1 + $jatahCuti->sisa_cuti;
                if ($totalSisaCuti <= 0) {
                    DB::rollBack();
                    return ['success' => false, 'message' => 'Tidak bisa ambil cuti besar karena tidak ada sisa cuti.'];
                }
                $jatahCuti->update(['sisa_cuti' => 0]);
                $cuti->update(['status' => 'disetujui', 'jatah_dikurangi' => true]);
                DB::commit();
                return ['success' => true, 'message' => 'Cuti besar disetujui, sisa cuti tahun ini direset.'];
            }

            $totalSisaCuti = $jatahCuti->sisa_cuti_N2 + $jatahCuti->sisa_cuti_N1 + $jatahCuti->sisa_cuti;
            if ($totalSisaCuti < $cuti->lama_cuti) {
                DB::rollBack();
                return ['success' => false, 'message' => 'Jatah cuti sudah habis!'];
            }

            $result = $this->prosesKurangiCuti($jatahCuti, $cuti->lama_cuti);

            if ($result['success']) {
                // [PENTING] Simpan catatan digital ke kolom 'pengurangan_detail'
                $cuti->update([
                    'status' => 'disetujui',
                    'jatah_dikurangi' => true,
                    'pengurangan_detail' => json_encode($result['pengurangan_json'])
                ]);

                Log::info('Jatah cuti berhasil dikurangi', [
                    'cuti_id' => $cutiId,
                    'detail' => $result['pengurangan_json']
                ]);

                DB::commit();
                return [
                    'success' => true,
                    'message' => 'Jatah cuti berhasil dikurangi.',
                    'detail_pengurangan' => $result['detail'],
                    'sisa_akhir' => $result['sisa_akhir']
                ];
            } else {
                DB::rollBack();
                return $result;
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error mengurangi jatah cuti: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()];
        }
    }

    /**
     * Proses pengurangan cuti dengan prioritas N2 → N1 → Current
     * 
     * @param JatahCuti $jatahCuti
     * @param int $lamaCuti
     * @return array
     */
     private function prosesKurangiCuti($jatahCuti, $lamaCuti)
    {
        $sisaCutiUntukDikurangi = $lamaCuti;
        $detailLog = []; // Untuk pesan ke user
        $penguranganJson = ['N2' => 0, 'N1' => 0, 'current' => 0]; // Untuk catatan di database

        // Step 1: Kurangi dari sisa_cuti_N2
        if ($sisaCutiUntukDikurangi > 0 && $jatahCuti->sisa_cuti_N2 > 0) {
            $kurangDariN2 = min($sisaCutiUntukDikurangi, $jatahCuti->sisa_cuti_N2);
            $jatahCuti->sisa_cuti_N2 -= $kurangDariN2;
            $sisaCutiUntukDikurangi -= $kurangDariN2;
            $penguranganJson['N2'] = $kurangDariN2; // Catat
            $detailLog[] = "Dikurangi {$kurangDariN2} hari dari cuti N-2";
        }

        // Step 2: Kurangi dari sisa_cuti_N1
        if ($sisaCutiUntukDikurangi > 0 && $jatahCuti->sisa_cuti_N1 > 0) {
            $kurangDariN1 = min($sisaCutiUntukDikurangi, $jatahCuti->sisa_cuti_N1);
            $jatahCuti->sisa_cuti_N1 -= $kurangDariN1;
            $sisaCutiUntukDikurangi -= $kurangDariN1;
            $penguranganJson['N1'] = $kurangDariN1; // Catat
            $detailLog[] = "Dikurangi {$kurangDariN1} hari dari cuti N-1";
        }

        // Step 3: Kurangi dari sisa_cuti tahun berjalan
        if ($sisaCutiUntukDikurangi > 0 && $jatahCuti->sisa_cuti > 0) {
            $kurangDariCurrent = min($sisaCutiUntukDikurangi, $jatahCuti->sisa_cuti);
            $jatahCuti->sisa_cuti -= $kurangDariCurrent;
            $sisaCutiUntukDikurangi -= $kurangDariCurrent;
            $penguranganJson['current'] = $kurangDariCurrent; // Catat
            $detailLog[] = "Dikurangi {$kurangDariCurrent} hari dari cuti tahun berjalan";
        }

        if ($sisaCutiUntukDikurangi > 0) {
            return ['success' => false, 'message' => "Jatah cuti tidak mencukupi!"];
        }

        $jatahCuti->save();

        return [
            'success' => true,
            'detail' => $detailLog,
            'pengurangan_json' => $penguranganJson, // Kirim catatan JSON ini
            'sisa_akhir' => [
                'sisa_cuti' => $jatahCuti->sisa_cuti,
                'sisa_cuti_N1' => $jatahCuti->sisa_cuti_N1,
                'sisa_cuti_N2' => $jatahCuti->sisa_cuti_N2,
                'total' => $jatahCuti->sisa_cuti + $jatahCuti->sisa_cuti_N1 + $jatahCuti->sisa_cuti_N2
            ]
        ];
    }

    /**
     * Cek apakah semua approval telah disetujui
     * 
     * @param int $cutiId
     * @return bool
     */
    private function isAllApprovalsApproved($cutiId)
    {
        $totalApprovals = ApprovalCuti::where('cuti_id', $cutiId)->count();
        $approvedCount = ApprovalCuti::where('cuti_id', $cutiId)
            ->where('status', 'disetujui')
            ->count();
        
        return $totalApprovals === $approvedCount && $totalApprovals > 0;
    }

    /**
     * Membuat jatah cuti default untuk tahun tertentu
     * 
     * @param string $nip
     * @param int $tahun
     * @return JatahCuti
     */
    private function createDefaultJatahCuti($nip, $tahun)
    {
        return JatahCuti::create([
            'nip' => $nip,
            'tahun' => $tahun,
            'jatah_cuti_tahunan' => 12,
            'sisa_cuti' => 12,
            'sisa_cuti_N1' => 0,
            'sisa_cuti_N2' => 0
        ]);
    }

    /**
     * Kembalikan jatah cuti jika cuti dibatalkan atau ditolak
     * 
     * @param int $cutiId
     * @return array
     */

/**
 * Mengembalikan jatah cuti berdasarkan detail pengurangan yang tersimpan
 */
    public function kembalikanJatahCuti($cutiId)
        {
            DB::beginTransaction();
            try {
                $cuti = Cuti::find($cutiId);
                if (!$cuti || !$cuti->jatah_dikurangi) {
                    return ['success' => false, 'message' => 'Cuti ini belum mengurangi jatah atau data tidak valid.'];
                }

                $tahunCuti = date('Y', strtotime($cuti->tanggal_mulai));
                $jatahCuti = JatahCuti::where('nip', $cuti->nip)->where('tahun', $tahunCuti)->first();

                if (!$jatahCuti) {
                    return ['success' => false, 'message' => 'Data jatah cuti tidak ditemukan.'];
                }

                // AMBIL DETAIL PENGURANGAN DARI DATABASE
                $penguranganDetail = json_decode($cuti->pengurangan_detail, true);
                
                if ($penguranganDetail && is_array($penguranganDetail)) {
                    // KEMBALIKAN SESUAI DETAIL ASLI
                    $jatahCuti->sisa_cuti_N2 += ($penguranganDetail['N2'] ?? 0);
                    $jatahCuti->sisa_cuti_N1 += ($penguranganDetail['N1'] ?? 0); 
                    $jatahCuti->sisa_cuti    += ($penguranganDetail['current'] ?? 0);
                    
                    Log::info("Jatah Cuti ID {$cuti->id} Dikembalikan: ", $penguranganDetail);
                } else {
                    // Fallback jika tidak ada detail, kembalikan semua ke tahun berjalan
                    $jatahCuti->sisa_cuti += $cuti->lama_cuti;
                    Log::warning("Tidak ada detail pengurangan untuk Cuti ID {$cuti->id}, jatah dikembalikan ke tahun berjalan.");
                }
                
                $jatahCuti->save();
                DB::commit();

                return ['success' => true, 'message' => "Jatah cuti sebanyak {$cuti->lama_cuti} hari berhasil dikembalikan."];

            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Error mengembalikan jatah cuti: ' . $e->getMessage());
                return ['success' => false, 'message' => 'Terjadi kesalahan sistem saat mengembalikan jatah cuti.'];
            }
        }
    
    /**
     * [BARU] Mengembalikan jatah cuti secara manual dengan jumlah hari tertentu.
     * Digunakan saat cuti disesuaikan/dibatalkan sebagian.
     */
    public function kembalikanJatahCutiManual($cutiId, $jumlahHari)
    {
        DB::beginTransaction();
        try {
            $cuti = Cuti::find($cutiId);
            if (!$cuti) return ['success' => false, 'message' => 'Data cuti tidak ditemukan.'];
            
            $tahunCuti = date('Y', strtotime($cuti->tanggal_mulai));
            $jatahCuti = JatahCuti::where('nip', $cuti->nip)->where('tahun', $tahunCuti)->first();
            if (!$jatahCuti) return ['success' => false, 'message' => 'Data jatah cuti tidak ditemukan.'];
            
            // Logika sederhana: kembalikan ke pos terakhir yang memiliki sisa (prioritas N -> N1 -> N2)
            // Ini adalah simplifikasi, logika bisa dibuat lebih kompleks jika perlu
            $jatahCuti->sisa_cuti += $jumlahHari;
            
            $jatahCuti->save();
            DB::commit();

            return ['success' => true, 'message' => "Berhasil mengembalikan {$jumlahHari} hari cuti."];

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error mengembalikan jatah cuti manual: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem saat pengembalian manual.'];
        }
    }

    /**
     * Get informasi jatah cuti untuk user tertentu
     */
   public function getJatahCutiInfo($nip, $tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        
        $jatahCuti = JatahCuti::where('nip', $nip)
            ->where('tahun', $tahun)
            ->first();

        if (!$jatahCuti) {
            return [
                'success' => false,
                'message' => 'Data jatah cuti tidak ditemukan untuk tahun ' . $tahun
            ];
        }

        return [
            'success' => true,
            'data' => [
                'tahun' => $tahun,
                'jatah_cuti_tahunan' => $jatahCuti->jatah_cuti_tahunan,
                'sisa_cuti' => $jatahCuti->sisa_cuti,
                'sisa_cuti_N1' => $jatahCuti->sisa_cuti_N1,
                'sisa_cuti_N2' => $jatahCuti->sisa_cuti_N2,
                'total_sisa' => $jatahCuti->sisa_cuti + $jatahCuti->sisa_cuti_N1 + $jatahCuti->sisa_cuti_N2,
                'cuti_terpakai' => $jatahCuti->jatah_cuti_tahunan - $jatahCuti->sisa_cuti
            ]
        ];
    }

    /**
     * Reset jatah cuti untuk tahun baru
     * Pindahkan sisa cuti ke N1 dan N2
     * * @param string $nip
     * @param int $tahunBaru
     * @return array
     */
    public function resetJatahCutiTahunan($nip, $tahunBaru)
    {
        try {
            DB::beginTransaction();

            $tahunSebelumnya = $tahunBaru - 1;
            $jatahCutiLama = JatahCuti::where('nip', $nip)
                ->where('tahun', $tahunSebelumnya)
                ->first();

            // Hitung sisa cuti tahun sebelumnya
            $sisaTahunLalu = $jatahCutiLama ? $jatahCutiLama->sisa_cuti : 0;

            // Konversi maksimal 6 hari dari sisa tahun lalu
            $sisaN1 = min($sisaTahunLalu, 6);

            // Tambahkan cuti ditangguhkan dari 2 tahun lalu (tanpa batasan 6)
            $tahunDuaSebelumnya = $tahunBaru - 2;
            $cutiDitangguhkan = Cuti::where('nip', $nip)
                ->whereYear('tanggal_mulai', $tahunDuaSebelumnya)
                ->where('status', 'ditangguhkan')
                ->sum('lama_cuti');

            if ($cutiDitangguhkan > 0) {
                $sisaN1 += $cutiDitangguhkan;
            }

            // Cek apakah user tidak pernah mengajukan cuti selama 2 tahun terakhir
            $adaCuti2Tahun = Cuti::where('nip', $nip)
                ->whereYear('tanggal_mulai', '>=', $tahunBaru - 2)
                ->exists();

            $sisaN2 = $adaCuti2Tahun ? 0 : 6;

            // =======================================================================
            // [PERBAIKAN UTAMA] Gunakan updateOrCreate untuk menangani kasus 
            // data sudah ada tapi kosong (bernilai 0).
            // =======================================================================
            $jatahCutiBaru = JatahCuti::updateOrCreate(
                [
                    'nip'   => $nip,
                    'tahun' => $tahunBaru,
                ],
                [
                    'jatah_cuti_tahunan' => 12,
                    'sisa_cuti'          => 12,
                    'sisa_cuti_N1'       => $sisaN1,
                    'sisa_cuti_N2'       => $sisaN2,
                ]
            );

            DB::commit();

            return [
                'success' => true,
                'message' => 'Jatah cuti tahun ' . $tahunBaru . ' berhasil dibuat atau diperbarui.',
                'data' => $jatahCutiBaru
            ];

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error saat reset jatah cuti: ' . $e->getMessage()); // Tambahkan Log untuk debug
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
<?php

namespace App\Imports;

use App\Models\User;
use App\Models\JatahCuti;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UserImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        // Ambil daftar opsi jabatan dan golongan satu kali saja untuk efisiensi
        $jabatanOptions = User::jabatanOptions();
        $golRuangOptions = User::golRuangOptions();

        DB::transaction(function () use ($rows, $jabatanOptions, $golRuangOptions) {
            foreach ($rows as $row) {
                $nip = trim($row['nip'] ?? '');
                $nama = trim($row['nama'] ?? '');

                if (empty($nip) || empty($nama) || User::where('nip', $nip)->exists()) {
                    continue;
                }

                // Logika pencocokan Jabatan yang fleksibel
                $jabatanFromExcel = trim($row['jabatan'] ?? '');
                $jabatanKeyToStore = null;
                if (!empty($jabatanFromExcel)) {
                    foreach ($jabatanOptions as $key => $label) {
                        // Cek 1: Apakah cocok dengan LABEL (misal: "Hakim" == "Hakim")
                        if (strcasecmp($jabatanFromExcel, $label) === 0) {
                            $jabatanKeyToStore = $key;
                            break;
                        }
                        // Cek 2: Apakah cocok dengan KEY (misal: "Hakim" == "HAKIM")
                        if (strcasecmp($jabatanFromExcel, $key) === 0) {
                            $jabatanKeyToStore = $key;
                            break;
                        }
                    }
                }

                // Logika pencocokan Golongan Ruang
                $golRuangLabelFromExcel = trim($row['gol_ruang'] ?? '');
                $golRuangValueToStore = null;
                 if (!empty($golRuangLabelFromExcel)) {
                    foreach ($golRuangOptions as $option) {
                        if (strcasecmp($golRuangLabelFromExcel, $option) === 0) {
                            $golRuangValueToStore = $option;
                            break;
                        }
                    }
                }
                
                $masaKerja = trim($row['masa_kerja'] ?? null);

                // Buat User Baru dengan data yang sudah divalidasi
                $user = User::create([
                    'nip'        => $nip,
                    'nama'       => $nama,
                    'password'   => Hash::make($nip),
                    'role'       => trim($row['role'] ?? 'pegawai'),
                    'jabatan'    => $jabatanKeyToStore, // Simpan Kunci yang sudah ditemukan
                    'unit_kerja' => trim($row['unit_kerja'] ?? 'Pengadilan Negeri Sidoarjo Kelas 1A Khusus'),
                    'gol_ruang'  => $golRuangValueToStore, // Simpan Value yang cocok
                    'masa_kerja' => $masaKerja !== '' ? $masaKerja : null,
                    'alamat'     => trim($row['alamat'] ?? null),
                    'no_telp'    => trim($row['no_telp'] ?? null),
                ]);

                // Buat Jatah Cuti Default
                JatahCuti::create([
                    'nip' => $user->nip,
                    'tahun' => date('Y'),
                    'jatah_cuti_tahunan' => 12,
                    'sisa_cuti' => 12,
                    'sisa_cuti_N1' => 0,
                    'sisa_cuti_N2' => 0,
                ]);
            }
        });
    }
}
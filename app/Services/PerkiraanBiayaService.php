<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PerkiraanBiayaService
{
    /**
     * Ambil semua pasien rawat inap aktif beserta kalkulasi biaya.
     * Mirror logika tampil() dari DlgPerkiraanBiayaRanap.java
     */
    public function getPasienAktif(string $search = '', string $bangsal = '', string $statusFilter = ''): array
    {
        // Query utama — pasien yang belum pulang
        $query = DB::table('kamar_inap')
            ->join('reg_periksa', 'kamar_inap.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('kamar', 'kamar_inap.kd_kamar', '=', 'kamar.kd_kamar')
            ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
            ->select([
                'kamar_inap.no_rawat',
                'reg_periksa.no_rkm_medis',
                'pasien.nm_pasien',
                'bangsal.nm_bangsal',
                'kamar.kd_kamar',
                'reg_periksa.biaya_reg',
                'kamar_inap.diagnosa_awal',
            ])
            ->where('kamar_inap.stts_pulang', '-')
            ->orderBy('bangsal.nm_bangsal');

        if (!empty($bangsal)) {
            $query->where('bangsal.nm_bangsal', $bangsal);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('kamar_inap.no_rawat', 'like', "%{$search}%")
                  ->orWhere('reg_periksa.no_rkm_medis', 'like', "%{$search}%")
                  ->orWhere('pasien.nm_pasien', 'like', "%{$search}%")
                  ->orWhere('kamar.kd_kamar', 'like', "%{$search}%");
            });
        }

        $rows = $query->get();

        $result = [];
        $totals = [
            'all' => 0, 'registrasi' => 0, 'laborat' => 0, 'radiologi' => 0,
            'operasi' => 0, 'obat' => 0, 'tindakan' => 0, 'tambahan' => 0,
            'potongan' => 0, 'kamar' => 0, 'harian' => 0, 'retur_obat' => 0,
            'resep_pulang' => 0, 'deposit' => 0,
        ];

        foreach ($rows as $row) {
            $noRawat = $row->no_rawat;
            $item = $this->hitungBiayaPasien($noRawat, $row);

            if (!empty($statusFilter) && $item['status_limit'] !== $statusFilter) {
                continue;
            }

            $result[] = $item;

            // Akumulasi total
            $totals['all']          += $item['jumlah'];
            $totals['registrasi']   += $item['registrasi'];
            $totals['laborat']      += $item['laborat'];
            $totals['radiologi']    += $item['radiologi'];
            $totals['operasi']      += $item['operasi'];
            $totals['obat']         += $item['obat'];
            $totals['tindakan']     += $item['tindakan'];
            $totals['tambahan']     += $item['tambahan'];
            $totals['potongan']     += $item['potongan'];
            $totals['kamar']        += $item['kamar'];
            $totals['harian']       += $item['harian'];
            $totals['retur_obat']   += $item['retur_obat'];
            $totals['resep_pulang'] += $item['resep_pulang'];
            $totals['deposit']      += $item['deposit'];
        }

        return ['data' => $result, 'totals' => $totals];
    }

    /**
     * Hitung semua komponen biaya untuk 1 pasien + status limit.
     */
    private function hitungBiayaPasien(string $noRawat, object $row): array
    {
        // Registrasi
        $registrasi = (float) $row->biaya_reg;

        // Laborat
        $laborat = $this->sum('select sum(periksa_lab.biaya) from periksa_lab where no_rawat = ?', $noRawat)
                 + $this->sum('select sum(detail_periksa_lab.biaya_item) from detail_periksa_lab where no_rawat = ?', $noRawat);

        // Radiologi
        $radiologi = $this->sum('select sum(biaya) from periksa_radiologi where no_rawat = ?', $noRawat);

        // Operasi (27 field)
        $operasi = $this->sum(
            'select sum(biayaoperator1+biayaoperator2+biayaoperator3+biayaasisten_operator1+biayaasisten_operator2+biayaasisten_operator3+biayainstrumen+biayadokter_anak+biayaperawaat_resusitas+biayadokter_anestesi+biayaasisten_anestesi+biayaasisten_anestesi2+biayabidan+biayabidan2+biayabidan3+biayaperawat_luar+biayaalat+biayasewaok+akomodasi+bagian_rs+biaya_omloop+biaya_omloop2+biaya_omloop3+biaya_omloop4+biaya_omloop5+biayasarpras+biaya_dokter_pjanak+biaya_dokter_umum) from operasi where no_rawat = ?',
            $noRawat
        );

        // Obat
        $obat = $this->sum('select sum(total) from detail_pemberian_obat where no_rawat = ?', $noRawat)
              + $this->sum('select sum(besar_tagihan) from tagihan_obat_langsung where no_rawat = ?', $noRawat)
              + $this->sum('select sum(hargasatuan*jumlah) from beri_obat_operasi where no_rawat = ?', $noRawat);

        // Tindakan dokter/paramedis (Ranap + Ralan)
        $tindakan = $this->sum('select sum(biaya_rawat) from rawat_inap_dr where no_rawat = ?', $noRawat)
                  + $this->sum('select sum(biaya_rawat) from rawat_inap_drpr where no_rawat = ?', $noRawat)
                  + $this->sum('select sum(biaya_rawat) from rawat_inap_pr where no_rawat = ?', $noRawat)
                  + $this->sum('select sum(biaya_rawat) from rawat_jl_dr where no_rawat = ?', $noRawat)
                  + $this->sum('select sum(biaya_rawat) from rawat_jl_drpr where no_rawat = ?', $noRawat)
                  + $this->sum('select sum(biaya_rawat) from rawat_jl_pr where no_rawat = ?', $noRawat);

        // Tambahan & Potongan
        $tambahan = $this->sum('select sum(besar_biaya) from tambahan_biaya where no_rawat = ?', $noRawat);
        $potongan  = $this->sum('select sum(besar_pengurangan) from pengurangan_biaya where no_rawat = ?', $noRawat);

        // Kamar
        $kamar = $this->sum('select sum(ttl_biaya) from kamar_inap where no_rawat = ?', $noRawat)
               + $this->sum('select sum(bs.besar_biaya) from biaya_sekali bs inner join kamar_inap ki on ki.kd_kamar=bs.kd_kamar where ki.no_rawat = ?', $noRawat);

        // Biaya harian
        $harian = $this->sum('select sum(bh.jml*bh.besar_biaya*ki.lama) from kamar_inap ki inner join biaya_harian bh on ki.kd_kamar=bh.kd_kamar where ki.no_rawat = ?', $noRawat);

        // Retur obat (negatif)
        $returObat = -1 * $this->sum('select sum(subtotal) from detreturjual where no_retur_jual like ?', "%{$noRawat}%");

        // Resep pulang
        $resepPulang = $this->sum('select sum(total) from resep_pulang where no_rawat = ?', $noRawat);

        // Deposit
        $deposit = $this->sum('select sum(besar_deposit) from deposit where no_rawat = ?', $noRawat);

        // Cek ranap_gabung (pasien digabung)
        $gabung = DB::selectOne('select no_rawat2 from ranap_gabung where no_rawat = ?', [$noRawat]);
        if ($gabung) {
            $nr2 = $gabung->no_rawat2;
            $laborat   += $this->sum('select sum(biaya) from periksa_lab where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_item) from detail_periksa_lab where no_rawat = ?', $nr2);
            $radiologi += $this->sum('select sum(biaya) from periksa_radiologi where no_rawat = ?', $nr2);
            $obat      += $this->sum('select sum(total) from detail_pemberian_obat where no_rawat = ?', $nr2)
                        + $this->sum('select sum(besar_tagihan) from tagihan_obat_langsung where no_rawat = ?', $nr2)
                        + $this->sum('select sum(hargasatuan*jumlah) from beri_obat_operasi where no_rawat = ?', $nr2);
            $tindakan  += $this->sum('select sum(biaya_rawat) from rawat_inap_dr where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_rawat) from rawat_inap_drpr where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_rawat) from rawat_inap_pr where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_rawat) from rawat_jl_dr where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_rawat) from rawat_jl_drpr where no_rawat = ?', $nr2)
                        + $this->sum('select sum(biaya_rawat) from rawat_jl_pr where no_rawat = ?', $nr2);
            $tambahan  += $this->sum('select sum(besar_biaya) from tambahan_biaya where no_rawat = ?', $nr2);
            $potongan  += $this->sum('select sum(besar_pengurangan) from pengurangan_biaya where no_rawat = ?', $nr2);
            $kamar     += $this->sum('select sum(ttl_biaya) from kamar_inap where no_rawat = ?', $nr2);
            $harian    += $this->sum('select sum(bh.jml*bh.besar_biaya*ki.lama) from kamar_inap ki inner join biaya_harian bh on ki.kd_kamar=bh.kd_kamar where ki.no_rawat = ?', $nr2);
            $returObat += -1 * $this->sum('select sum(subtotal) from detreturjual where no_retur_jual like ?', "%{$nr2}%");
            $resepPulang += $this->sum('select sum(total) from resep_pulang where no_rawat = ?', $nr2);
        }

        $jumlah = $laborat + $radiologi + $operasi + $obat + $tindakan
                + $tambahan + $potongan + $kamar + $registrasi
                + $harian + $returObat + $resepPulang;

        // Perkiraan Tarif: dari inacbg_dummy (split ICD-10 koma)
        $perkiraanTarif = 0;
        $diagnosaAwal   = $row->diagnosa_awal ?? '';

        if (!empty($diagnosaAwal) && $diagnosaAwal !== '-') {
            $kodePenyakit = array_map('trim', explode(',', $diagnosaAwal));
            foreach ($kodePenyakit as $kd) {
                if (empty($kd)) continue;
                $dummy = DB::selectOne('select biaya from inacbg_dummy where TRIM(kd_penyakit) = TRIM(?)', [$kd]);
                if ($dummy) {
                    $perkiraanTarif += (float) $dummy->biaya;
                }
            }
        }

        // Fallback ke manual
        if ($perkiraanTarif == 0) {
            $manual = DB::selectOne('select tarif from perkiraan_biaya_ranap where no_rawat = ?', [$noRawat]);
            if ($manual) {
                $perkiraanTarif = (float) $manual->tarif;
            }
        }

        // 3-level status: Aman / Mendekati Limit / Tidak Aman
        // Threshold warning: sudah memakai >= 80% dari perkiraan tarif
        $THRESHOLD_WARNING = 0.80;

        if ($perkiraanTarif <= 0) {
            $status = 'Aman'; // tidak ada perkiraan → tidak bisa dinilai
        } elseif ($jumlah >= $perkiraanTarif) {
            $status = 'Tidak Aman';  // >= 100% → merah
        } elseif ($jumlah >= ($perkiraanTarif * $THRESHOLD_WARNING)) {
            $status = 'Mendekati';   // 80–99% → kuning
        } else {
            $status = 'Aman';        // < 80% → hijau
        }

        // Perujuk
        $perujukRow = DB::selectOne('select perujuk from rujuk_masuk where no_rawat = ?', [$noRawat]);
        $perujuk = $perujukRow ? $perujukRow->perujuk : '-';

        return [
            'no_rawat'        => $noRawat,
            'no_rkm_medis'    => $row->no_rkm_medis,
            'nm_pasien'       => $row->nm_pasien,
            'lokasi'          => $row->kd_kamar . ' ' . $row->nm_bangsal,
            'nm_bangsal'      => $row->nm_bangsal,
            'perujuk'         => $perujuk,
            'registrasi'      => $registrasi,
            'tindakan'        => $tindakan,
            'obat'            => $obat,
            'retur_obat'      => $returObat,
            'resep_pulang'    => $resepPulang,
            'laborat'         => $laborat,
            'radiologi'       => $radiologi,
            'potongan'        => $potongan,
            'tambahan'        => $tambahan,
            'kamar'           => $kamar,
            'operasi'         => $operasi,
            'harian'          => $harian,
            'jumlah'          => $jumlah,
            'deposit'         => $deposit,
            'kekurangan'      => $deposit - $jumlah,
            'diagnosa_awal'   => $diagnosaAwal,
            'perkiraan_tarif' => $perkiraanTarif,
            'status_limit'    => $status,
        ];
    }

    /**
     * Ambil daftar bangsal aktif.
     */
    public function getBangsalList(): array
    {
        return DB::table('bangsal')
            ->select('nm_bangsal')
            ->orderBy('nm_bangsal')
            ->pluck('nm_bangsal')
            ->toArray();
    }

    /**
     * Summary statistik untuk cards.
     */
    public function getSummary(array $data): array
    {
        $totalPasien   = count($data);
        $totalBiaya    = array_sum(array_column($data, 'jumlah'));
        $totalDeposit  = array_sum(array_column($data, 'deposit'));
        $tidakAman     = count(array_filter($data, fn($r) => $r['status_limit'] === 'Tidak Aman'));
        $mendekati     = count(array_filter($data, fn($r) => $r['status_limit'] === 'Mendekati'));

        return [
            'total_pasien'  => $totalPasien,
            'tidak_aman'    => $tidakAman,
            'mendekati'     => $mendekati,
            'total_biaya'   => $totalBiaya,
            'total_deposit' => $totalDeposit,
        ];
    }

    /**
     * Ambil semua data inacbg_dummy join penyakit.
     */
    public function getInacbgDummy(string $search = ''): \Illuminate\Support\Collection
    {
        return DB::table('inacbg_dummy')
            ->leftJoin('penyakit', 'inacbg_dummy.kd_penyakit', '=', 'penyakit.kd_penyakit')
            ->select(['inacbg_dummy.kd_penyakit', 'penyakit.nm_penyakit', 'inacbg_dummy.biaya'])
            ->when(!empty($search), function ($q) use ($search) {
                $q->where('inacbg_dummy.kd_penyakit', 'like', "%{$search}%")
                  ->orWhere('penyakit.nm_penyakit', 'like', "%{$search}%");
            })
            ->orderBy('inacbg_dummy.kd_penyakit')
            ->get();
    }

    /**
     * Helper: jalankan query scalar, return float.
     */
    private function sum(string $sql, string $param): float
    {
        try {
            $row = DB::selectOne($sql, [$param]);
            if ($row) {
                $val = array_values((array) $row)[0];
                return (float) ($val ?? 0);
            }
        } catch (\Exception $e) {
            // Tabel mungkin tidak ada di semua instalasi
        }
        return 0.0;
    }
}

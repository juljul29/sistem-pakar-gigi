<?php

namespace App\Services;

use App\Models\Gejala;
use App\Models\Rule;
use Illuminate\Support\Collection;

class ForwardChainingService
{
    /**
     * Jalankan inferensi Forward Chaining dari fakta gejala terpilih.
     *
     * @param  Collection<int, Gejala>  $gejalaTerpilih
     * @return array{hasil: string, tingkat_urgensi: string, rules_terpicu: Collection<int, Rule>}
     */
    public function proses(Collection $gejalaTerpilih): array
    {
        $fakta = $gejalaTerpilih->pluck('kode_gejala')->all();
        $rules = Rule::with('kondisis.gejala')
            ->where('is_active', true)
            ->orderByDesc('prioritas')
            ->orderBy('kode_rule')
            ->get();

        $terpicu = collect();
        $kandidat = [];

        do {
            $adaBaru = false;
            foreach ($rules as $rule) {
                if ($terpicu->contains('id', $rule->id) || ! $this->semuaKondisiTerpenuhi($rule, $fakta)) {
                    continue;
                }

                $terpicu->push($rule);
                $adaBaru = true;

                if ($rule->tipe_hasil === 'fakta') {
                    $fakta[] = $rule->kode_fakta_hasil;
                } else {
                    $kandidat[] = $rule;
                }
            }
        } while ($adaBaru);

        $hasil = $this->tentukanHasil($kandidat);
        $urgensi = $gejalaTerpilih->contains('is_red_flag', true)
            ? 'merah'
            : ($hasil === 'penambalan' ? 'hijau' : 'kuning');

        return [
            'hasil' => $hasil,
            'tingkat_urgensi' => $urgensi,
            'rules_terpicu' => $terpicu,
        ];
    }

    private function semuaKondisiTerpenuhi(Rule $rule, array $fakta): bool
    {
        if ($rule->kondisis->isEmpty()) {
            return false;
        }

        foreach ($rule->kondisis as $kondisi) {
            $nilai = $kondisi->tipe === 'gejala'
                ? $kondisi->gejala?->kode_gejala
                : $kondisi->kode_fakta;

            if (! in_array($nilai, $fakta, true)) {
                return false;
            }
        }

        return true;
    }

    /** @param  Rule[]  $kandidat */
    private function tentukanHasil(array $kandidat): string
    {
        if ($kandidat === []) {
            return 'perlu_pemeriksaan';
        }

        $prioritasTertinggi = max(array_map(fn (Rule $rule) => $rule->prioritas, $kandidat));
        $keputusan = collect($kandidat)
            ->where('prioritas', $prioritasTertinggi)
            ->pluck('keputusan')
            ->unique();

        return $keputusan->count() === 1 ? $keputusan->first() : 'perlu_pemeriksaan';
    }
}

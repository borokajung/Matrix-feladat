<?php

class Matrix {
    public static function isPrime($szam) {
        if ($szam < 2) return false;
        for ($i = 2; $i <= sqrt($szam); $i++) {
            if ($szam % $i == 0) return false;
        }
        return true;
    }

    public function generalSima() {
        $tomb = [];
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                $tomb[$i][$j] = $i * 10 + $j;
            }
        }
        return $tomb;
    }

    public function generalVeletlen() {
        $tomb = [];
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                $tomb[$i][$j] = rand(0, 99);
            }
        }
        return $tomb;
    }

    public function generalEgyedi() {
        $szamok = range(0, 99);
        shuffle($szamok); 
        
        $tomb = [];
        $index = 0;
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                $tomb[$i][$j] = $szamok[$index];
                $index++;
            }
        }
        return $tomb;
    }

    public function getStatistinak($matrix) {
        $lista = [];
        foreach ($matrix as $sor) {
            foreach ($sor as $elem) {
                $lista[] = $elem;
            }
        }

        $osszeg = array_sum($lista);
        $min = min($lista);
        $max = max($lista);
        $harommal_oszthato = 0;
        foreach ($lista as $szam) {
            if ($szam % 3 == 0) $harommal_oszthato += $szam;
        }
        $primDb = 0;
        foreach ($lista as $szam) {
            if (self::isPrime($szam)) $primDb++;
        }

        $elofordulasok = array_count_values($lista);
        arsort($elofordulasok); 
        $leggyakoribbSzam = array_key_first($elofordulasok);
        $hanyszor = $elofordulasok[$leggyakoribbSzam];
        $egyediLista = array_unique($lista);
        sort($egyediLista);
        $masodikMin = $egyediLista[1] ?? $egyediLista[0]; 
        $masodikMax = $egyediLista[count($egyediLista) - 2] ?? $egyediLista[count($egyediLista) - 1];
        $hianyzo = array_diff(range(0, 99), $lista);

        return [
            'min' => $min,
            'max' => $max,
            'sum' => $osszeg,
            'div3' => $harommal_oszthato,
            'prim_db' => $primDb,
            'mode' => $leggyakoribbSzam,
            'mode_count' => $hanyszor,
            'sec_min' => $masodikMin,
            'sec_max' => $masodikMax,
            'missing' => implode(', ', $hianyzo)
        ];
    }
}
?>

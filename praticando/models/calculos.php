<?php
class Calculos {

    public function dobro($num) {
        return $num * 2;
    }

    public function classificarSinal($num) {
        if ($num < 0) return "negativo";
        if ($num > 0) return "positivo";
        return "zero";
    }

    public function diferenca($n1, $n2) {
        return $n1 - $n2;
    }

    public function tabuada($num, $limite = 12) {
        $linhas = [];
        for ($i = 1; $i <= $limite; $i++) {
            $linhas[] = "$num x $i = " . ($num * $i);
        }
        return $linhas;
    }

    public function somar(...$numeros) {
        return array_sum($numeros);
    }

    public function maior(...$numeros) {
        return max($numeros);
    }

    public function contar($limite) {
        return range(1, $limite);
    }
}
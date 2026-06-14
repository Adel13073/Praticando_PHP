<?php
require_once __DIR__ . '/../models/Calculos.php';

class ExerciciosController {

    private $calc;
    public $resultados = [];

    public function __construct() {
        $this->calc = new calculos();
    }

    public function processar() {
        if (!isset($_POST['form'])) return;

        switch ($_POST['form']) {

            case 'ex1':
                if (isset($_POST['num'])) {
                    $num = $_POST['num'];
                    $this->resultados['ex1'] = [
                        'num'   => $num,
                        'dobro' => $this->calc->dobro($num)
                    ];
                }
                break;

            case 'ex2':
                if (isset($_POST['num'])) {
                    $num = $_POST['num'];
                    $this->resultados['ex2'] = [
                        'num'           => $num,
                        'classificacao' => $this->calc->classificarSinal($num)
                    ];
                }
                break;

            case 'ex3':
                if (isset($_POST['n1'], $_POST['n2'])) {
                    $n1 = $_POST['n1'];
                    $n2 = $_POST['n2'];
                    $this->resultados['ex3'] = [
                        'n1' => $n1,
                        'n2' => $n2,
                        'diferenca' => $this->calc->diferenca($n1, $n2)
                    ];
                }
                break;

            case 'ex4':
                if (isset($_POST['tabuada'])) {
                    $tabuada = $_POST['tabuada'];
                    $this->resultados['ex4'] = [
                        'tabuada' => $tabuada,
                        'linhas'  => $this->calc->tabuada($tabuada)
                    ];
                }
                break;

            case 'ex5':
                if (isset($_POST['num1'], $_POST['num2'], $_POST['num3'], $_POST['num4'], $_POST['num5'])) {
                    $nums = [
                        $_POST['num1'], $_POST['num2'], $_POST['num3'],
                        $_POST['num4'], $_POST['num5']
                    ];
                    $this->resultados['ex5'] = [
                        'numeros' => $nums,
                        'soma'    => $this->calc->somar(...$nums)
                    ];
                }
                break;

            case 'ex6':
                if (isset($_POST['num1'], $_POST['num2'], $_POST['num3'])) {
                    $nums = [$_POST['num1'], $_POST['num2'], $_POST['num3']];
                    $this->resultados['ex6'] = [
                        'numeros' => $nums,
                        'maior'   => $this->calc->maior(...$nums)
                    ];
                }
                break;

            case 'ex7':
                if (isset($_POST['limite'])) {
                    $limite = $_POST['limite'];
                    $this->resultados['ex7'] = [
                        'limite'  => $limite,
                        'numeros' => $this->calc->contar($limite)
                    ];
                }
                break;
        }
    }

    /** Preserva o valor digitado,Mesmo depois de apresentar o resultado */
    public function valorAnterior($form, $campo) {
        if (isset($_POST['form']) && $_POST['form'] === $form && isset($_POST[$campo])) {
            return htmlspecialchars($_POST[$campo]);
        }
        return ;
    }
}
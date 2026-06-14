<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios PHP</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>Exercícios PHP</h1>
    <p>Conceitos básicos de variáveis, condições, ciclos e funções</p>
</header>

<div class="grid">

    <!-- EXERCÍCIO 1 -->
    <div class="card">
        <div class="card-header">
            <span class="num">1</span>
            <h2>Dobro de um número</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex1" method="POST">
                <input type="hidden" name="form" value="ex1">
                <div>
                    <label>Número:</label>
                    <input type="number" name="num" required
                        value="<?= $controller->valorAnterior('ex1', 'num') ?>">
                </div>
                <button type="submit">Calcular Dobro</button>
            </form>
            <?php if (isset($resultados['ex1'])): ?>
                <div class="resultado">
                    O número utilizado é: <strong><?= $resultados['ex1']['num'] ?></strong><br>
                    O dobro deste número é: <strong><?= $resultados['ex1']['dobro'] ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 2 -->
    <div class="card">
        <div class="card-header">
            <span class="num">2</span>
            <h2>Positivo ou negativo</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex2" method="POST">
                <input type="hidden" name="form" value="ex2">
                <div>
                    <label>Número:</label>
                    <input type="number" name="num" required
                        value="<?= $controller->valorAnterior('ex2', 'num') ?>">
                </div>
                <button type="submit">Verificar</button>
            </form>
            <?php if (isset($resultados['ex2'])): ?>
                <div class="resultado">
                    O número utilizado é: <strong><?= $resultados['ex2']['num'] ?></strong><br>
                    O número é <strong><?= $resultados['ex2']['classificacao'] ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 3 -->
    <div class="card">
        <div class="card-header">
            <span class="num">3</span>
            <h2>Diferença entre dois números</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex3" method="POST">
                <input type="hidden" name="form" value="ex3">
                <div>
                    <label>Primeiro número:</label>
                    <input type="number" name="n1" required
                        value="<?= $controller->valorAnterior('ex3', 'n1') ?>">
                </div>
                <div>
                    <label>Segundo número:</label>
                    <input type="number" name="n2" required
                        value="<?= $controller->valorAnterior('ex3', 'n2') ?>">
                </div>
                <button type="submit">Calcular Diferença</button>
            </form>
            <?php if (isset($resultados['ex3'])): ?>
                <div class="resultado">
                    A diferença entre <?= $resultados['ex3']['n1'] ?> e <?= $resultados['ex3']['n2'] ?> é: <?= $resultados['ex3']['diferenca'] ?>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 4 -->
    <div class="card">
        <div class="card-header">
            <span class="num">4</span>
            <h2>Tabuada</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex4" method="POST">
                <input type="hidden" name="form" value="ex4">
                <div>
                    <label>Número para a tabuada:</label>
                    <input type="number" name="tabuada" required
                        value="<?= $controller->valorAnterior('ex4', 'tabuada') ?>">
                </div>
                <button type="submit">Gerar Tabuada</button>
            </form>
            <?php if (isset($resultados['ex4'])): ?>
                <div class="resultado">
                    Tabuada do <strong><?= $resultados['ex4']['tabuada'] ?></strong>:<br>
                    <?= implode('<br>', $resultados['ex4']['linhas']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 5 -->
    <div class="card">
        <div class="card-header">
            <span class="num">5</span>
            <h2>Soma de cinco números</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex5" method="POST">
                <input type="hidden" name="form" value="ex5">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <div>
                    <label>Número <?= $i ?>:</label>
                    <input type="number" name="num<?= $i ?>" required
                        value="<?= $controller->valorAnterior('ex5', 'num' . $i) ?>">
                </div>
                <?php endfor; ?>
                <button type="submit">Calcular Soma</button>
            </form>
            <?php if (isset($resultados['ex5'])): ?>
                <div class="resultado">
                    Os números somados são: <strong><?= implode(', ', $resultados['ex5']['numeros']) ?></strong><br>
                    O resultado da soma de todos eles é: <strong><?= $resultados['ex5']['soma'] ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 6 -->
    <div class="card">
        <div class="card-header">
            <span class="num">6</span>
            <h2>Maior número</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex6" method="POST">
                <input type="hidden" name="form" value="ex6">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                <div>
                    <label>Número <?= $i ?>:</label>
                    <input type="number" name="num<?= $i ?>" required
                        value="<?= $controller->valorAnterior('ex6', 'num' . $i) ?>">
                </div>
                <?php endfor; ?>
                <button type="submit">Encontrar Maior</button>
            </form>
            <?php if (isset($resultados['ex6'])): ?>
                <div class="resultado">
                    Os números analisados são: <strong><?= implode(', ', $resultados['ex6']['numeros']) ?></strong><br>
                    O maior número dentre eles é: <strong><?= $resultados['ex6']['maior'] ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- EXERCÍCIO 7 -->
    <div class="card">
        <div class="card-header">
            <span class="num">7</span>
            <h2>Contagem de 1 até N</h2>
        </div>
        <div class="card-body">
            <form action="index.php#ex7" method="POST">
                <input type="hidden" name="form" value="ex7">
                <div>
                    <label>Contar até:</label>
                    <input type="number" name="limite" min="1" required
                        value="<?= $controller->valorAnterior('ex7', 'limite') ?>">
                </div>
                <button type="submit">Contar</button>
            </form>
            <?php if (isset($resultados['ex7'])): ?>
                <div class="resultado">
                    Contando de 1 até <strong><?= $resultados['ex7']['limite'] ?></strong>:<br>
                    <?= implode('<br>', $resultados['ex7']['numeros']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>
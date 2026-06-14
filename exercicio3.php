<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 3</title>
     <style>
         form {
             margin: 20px;
             color: #206ad0;
             text-shadow: 1px 1px 2px #000000;
         }
          </style>
</head>




<body>
    <form action="exercicio3.php" method="POST">
        <label>Primeiro número:</label>
        <input type="number" name="n1" required><br><br>
        <label>Segundo número:</label>
        <input type="number" name="n2" required><br><br>
        <button type="submit">Calcular Diferença</button>
    </form>
   <?php
    if (isset($_POST['n1'], $_POST['n2'])) {
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $diferenca = $n1 - $n2;
        echo "A diferença entre " . $n1 . " e " . $n2 . " é: " . $diferenca . ".";
    }
    ?>
</body>
</html>



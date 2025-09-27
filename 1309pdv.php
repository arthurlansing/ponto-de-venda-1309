<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label>loja iperfodastica 9000</label><br><br>
        <label>Arroz (R$25,00)</label>
        <input type="number" name="arroz"></input><br>
        <label>Feijão (R$8,00)</label>
        <input type="number" name="feijao"></input><br>
        <label>Leite (R$4,50)</label>
        <input type="number" name="leite"></input><br>
        <label>Pão de forma (R$7,00)</label>
        <input type="number" name="pao-de-forma"></input><br>
        <label>Mateiga (R$9,00)</label>
        <input type="number" name="manteiga"></input><br>
        
        
        <input type="submit" name="btn-submit" value="Calcular Total">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $arroz = $_POST['arroz'];
        $feijao = $_POST['feijao'];
        $leite = $_POST['leite'];
        $pao_de_forma = $_POST['pao-de-forma'];
        $manteiga = $_POST['manteiga'];
        $valor_total = ($arroz * 25) +
        ($feijao * 8) +
        ($leite * 4.5) +
        ($pao_de_forma * 7) +
        ($manteiga * 9);

        if ($valor_total > 50) {
            $valor_total *= 0.9;
        }

        echo ("Valor a ser pago: R$$valor_total");
    }
    ?>
</body>

</html>
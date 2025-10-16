<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = array();
    $pares = 0;
    $impares = 0;
    

    for ($i = 1; $i <= 5; $i++) {
        $numero = (int) $_POST["numero$i"];
        $numeros[] = $numero;
        

        if ($numero % 2 == 0) {
            $pares++;
        } else {
            $impares++;
        }
    }
    

    if ($pares > $impares) {
        $resultado = "Mais pares";
        $classe = "mais-pares";
    } elseif ($impares > $pares) {
        $resultado = "Mais ímpares";
        $classe = "mais-impares";
    } else {
        $resultado = "Quantidade igual";
        $classe = "igual";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Análise de Números</title>
</head>
<body>
    <div class="container">
        <h2>Análise de Números - Pares e Ímpares</h2>
        
        <form method="post">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="form-group">
                    <label for="numero<?php echo $i; ?>">Número <?php echo $i; ?>:</label>
                    <input type="number" id="numero<?php echo $i; ?>" name="numero<?php echo $i; ?>" required>
                </div>
            <?php endfor; ?>
            
            <button type="submit">Analisar Números</button>
        </form>
        
        <?php if (isset($numeros)): ?>
            <div class="resultado <?php echo $classe; ?>">
                <h3>Resultado da Análise:</h3>
                
                <p><strong>Números digitados:</strong></p>
                <div class="numeros-lista">
                    <?php foreach ($numeros as $numero): ?>
                        <div class="numero-item <?php echo ($numero % 2 == 0) ? 'par' : 'impar'; ?>">
                            <?php echo $numero; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <p><strong>Quantidade de pares:</strong> <?php echo $pares; ?></p>
                <p><strong>Quantidade de ímpares:</strong> <?php echo $impares; ?></p>
                <p><strong>Resultado:</strong> <?php echo $resultado; ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
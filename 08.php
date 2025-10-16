<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = (float) $_POST["peso"];
    $altura = (float) $_POST["altura"];

    $imc = $peso / ($altura * $altura);
    

    if ($imc < 18.5) {
        $classificacao = "Abaixo do peso";
        $classe = "abaixo-peso";
    } elseif ($imc >= 18.5 && $imc <= 24.9) {
        $classificacao = "Peso normal";
        $classe = "peso-normal";
    } else {
        $classificacao = "Acima do peso";
        $classe = "acima-peso";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de IMC</title>
  
</head>
<body>
    <div class="container">
        <h2>Calculadora de IMC</h2>
        
        <form method="post">
            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" id="peso" name="peso" min="1" max="300" step="0.1" required>
            </div>
            
            <div class="form-group">
                <label for="altura">Altura (m):</label>
                <input type="number" id="altura" name="altura" min="0.5" max="2.5" step="0.01" required>
            </div>
            
            <button type="submit">Calcular IMC</button>
        </form>
        
        <?php if (isset($imc)): ?>
            <div class="resultado <?php echo $classe; ?>">
                <h3>Resultado:</h3>
                <p><strong>Peso:</strong> <?php echo number_format($peso, 1); ?> kg</p>
                <p><strong>Altura:</strong> <?php echo number_format($altura, 2); ?> m</p>
                <p><strong>IMC:</strong> <?php echo number_format($imc, 1); ?></p>
                <p><strong>Classificação:</strong> <?php echo $classificacao; ?></p>
            </div>
        <?php endif; ?>
        
 
            </table>
        </div>
    </div>
</body>
</html>
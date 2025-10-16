<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor_compra = (float) $_POST["valor_compra"];
    

    if ($valor_compra > 100) {
        $desconto = $valor_compra * 0.10;
        $valor_final = $valor_compra - $desconto;
        $mensagem_desconto = "Desconto de 10% aplicado!";
        $classe = "com-desconto";
    } else {
        $desconto = 0;
        $valor_final = $valor_compra;
        $mensagem_desconto = "Sem desconto aplicável";
        $classe = "sem-desconto";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Desconto</title>
</head>
<body>
    <div class="container">
        <h2>Calculadora de Desconto</h2>
        
        <form method="post">
            <div class="form-group">
                <label for="valor_compra">Valor da compra (R$):</label>
                <input type="number" id="valor_compra" name="valor_compra" min="0" step="0.01" required>
            </div>
            
            <button type="submit">Calcular Desconto</button>
        </form>
        
        <?php if (isset($valor_compra)): ?>
            <div class="resultado <?php echo $classe; ?>">
                <h3>Resultado:</h3>
                <p><strong>Valor original:</strong> R$ <?php echo number_format($valor_compra, 2, ',', '.'); ?></p>
                
                <?php if ($valor_compra > 100): ?>
                    <p><strong>Desconto (10%):</strong> R$ <?php echo number_format($desconto, 2, ',', '.'); ?></p>
                <?php endif; ?>
                
                <p><strong>Valor final:</strong> R$ <?php echo number_format($valor_final, 2, ',', '.'); ?></p>
                <p><strong>Status:</strong> <?php echo $mensagem_desconto; ?></p>
            </div>
        <?php endif; ?>
        
            <strong>Regra de desconto:</strong> Compras acima de R$ 100,00 recebem 10% de desconto.
        </div>
    </div>
</body>
</html>
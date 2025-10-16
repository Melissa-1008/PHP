<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nota = (float) $_POST["nota"];
    
    if ($nota >= 9) {
        $conceito = 'A';
        $descricao = 'Excelente';
        $classe = 'conceito-a';
    } elseif ($nota >= 7) {
        $conceito = 'B';
        $descricao = 'Bom';
        $classe = 'conceito-b';
    } elseif ($nota >= 5) {
        $conceito = 'C';
        $descricao = 'Regular';
        $classe = 'conceito-c';
    } else {
        $conceito = 'D';
        $descricao = 'Insuficiente';
        $classe = 'conceito-d';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Classificação de Notas</title>
    <style>
       
    </style>
</head>
<body>
    <div class="container">
        <h2>Classificação de Notas com Conceitos</h2>
        
        <form method="post">
            <div class="form-group">
                <label for="nota">Nota do aluno (0 a 10):</label>
                <input type="number" id="nota" name="nota" min="0" max="10" step="0.1" required>
            </div>
            
            <button type="submit">Classificar</button>
        </form>
        
        <?php if (isset($nota)): ?>
            <div class="resultado <?php echo $classe; ?>">
                <h3>Resultado:</h3>
                <p><strong>Nota:</strong> <?php echo number_format($nota, 1); ?></p>
                <p><strong>Conceito:</strong> 
                    <span class="conceito-badge badge-<?php echo strtolower($conceito); ?>">
                        <?php echo $conceito; ?>
                    </span>
                </p>
                <p><strong>Desempenho:</strong> <?php echo $descricao; ?></p>
            </div>
        <?php endif; ?>

            </table>
        </div>
    </div>
</body>
</html>
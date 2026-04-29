<?php

// 1. Saudação personalizada
function saudacao($nome) {
    return "Olá, $nome! Seja bem-vindo(a)!";
}

// 2. Soma de dois números
function somar($a, $b) {
    return $a + $b;
}

// 3. Verificar se é par ou ímpar
function verificarParImpar($numero) {
    if ($numero % 2 == 0) {
        return "Par";
    } else {
        return "Ímpar";
    }
}

// 4. Maior entre três números
function maiorNumero($a, $b, $c) {
    return max($a, $b, $c);
}

// 5. Inverter string sem função pronta
function inverterString($texto) {
    $invertida = "";
    for ($i = strlen($texto) - 1; $i >= 0; $i--) {
        $invertida .= $texto[$i];
    }
    return $invertida;
}

// 6. Aplicar desconto
function calcularDesconto($valor) {
    if ($valor > 500) {
        $desconto = 0.20;
    } elseif ($valor > 300) {
        $desconto = 0.15;
    } elseif ($valor > 100) {
        $desconto = 0.10;
    } else {
        $desconto = 0;
    }

    return $valor - ($valor * $desconto);
}

// 7. Gerar login
function gerarLogin($nome, $sobrenome) {
    $nome = strtolower(trim($nome));
    $sobrenome = strtolower(trim($sobrenome));
    return $nome . "." . $sobrenome;
}

// 8. Calcular frete
function calcularFrete($valor) {
    if ($valor <= 100) {
        return 20;
    } elseif ($valor <= 300) {
        return 15;
    } else {
        return 0;
    }
}

// 9. Validar senha
function validarSenha($senha) {
    if (strlen($senha) < 8) {
        return "Senha inválida: mínimo de 8 caracteres.";
    }
    if (!preg_match('/[0-9]/', $senha)) {
        return "Senha inválida: deve conter pelo menos um número.";
    }
    if (!preg_match('/[A-Z]/', $senha)) {
        return "Senha inválida: deve conter pelo menos uma letra maiúscula.";
    }
    return "Senha válida!";
}

// 10. Gerar token aleatório
function gerarToken($tamanho = 10) {
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $token = '';

    for ($i = 0; $i < $tamanho; $i++) {
        $indice = rand(0, strlen($caracteres) - 1);
        $token .= $caracteres[$indice];
    }

    return $token;
}

 header('Content-Type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercícios de Funções PHP</title>
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; }
        .resultado { background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <h1>Resultados dos Exercícios</h1>
    
    <div class="resultado">
        <strong>1. Saudação:</strong> <?php echo saudacao("João"); ?>
    </div>

    <div class="resultado">
        <strong>2. Soma de 10 + 5:</strong> <?php echo somar(10, 5); ?>
    </div>

    <div class="resultado">
        <strong>3. 7 é Par ou Ímpar:</strong> <?php echo verificarParImpar(7); ?>
    </div>

    <div class="resultado">
        <strong>4. Maior entre 5, 15, 8:</strong> <?php echo maiorNumero(5, 15, 8); ?>
    </div>

    <div class="resultado">
        <strong>5. "PHP" invertido:</strong> <?php echo inverterString("PHP"); ?>
    </div>

    <div class="resultado">
        <strong>6. Desconto para R$ 450:</strong> R$ <?php echo number_format(calcularDesconto(450), 2, ',', '.'); ?>
    </div>

    <div class="resultado">
        <strong>7. Login de João Silva:</strong> <?php echo gerarLogin("João", "Silva"); ?>
    </div>

    <div class="resultado">
        <strong>8. Frete para R$ 150:</strong> R$ <?php echo calcularFrete(150); ?>
    </div>

    <div class="resultado">
        <strong>9. Validar senha "Abc12345":</strong> <?php echo validarSenha("Abc12345"); ?>
    </div>

    <div class="resultado">
        <strong>10. Token aleatório (15 caracteres):</strong> <?php echo gerarToken(15); ?>
    </div>
</body>
</html>
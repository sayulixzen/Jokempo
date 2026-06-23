<?php
 
function verificarVencedor($jogador, $computador) {

    if ($jogador === $computador) {
        return "Empate";
    }
     
    // 1 = Pedra, 2 = Papel, 3 = Tesoura
    if (
        ($jogador == 1 && $computador == 3) || // Pedra vence Tesoura
        ($jogador == 2 && $computador == 1) || // Papel vence Pedra
        ($jogador == 3 && $computador == 2)    // Tesoura vence Papel
    ) {
        return "Jogador vence"; [cite: 35]
    }
     
    return "Computador vence";
}

$jogou = false;
$resultado = "";
$jogador_nome = "";
$computador_nome = "";
$jogador_gif = "";
$computador_gif = "";

$opcoes = [
    1 => [
        'nome' => 'Pedra', 
        'gif' => 'https://media.giphy.com/media/xT9Igzo2MGGyTq1fzy/giphy.gif'
    ],
    2 => [
        'nome' => 'Papel', 
        'gif' => 'https://media.giphy.com/media/3o72FfM5HJydzafgUE/giphy.gif'
    ],
    3 => [
        'nome' => 'Tesoura', 
        'gif' => 'https://media.giphy.com/media/26AHLBZUC1n53ozi8/giphy.gif'
    ]
];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['escolha'])) {
    $escolha_jogador = (int) $_POST['escolha'];
    
    $escolha_computador = rand(1, 3);
    
    $jogador_nome = $opcoes[$escolha_jogador]['nome'];
    $jogador_gif = $opcoes[$escolha_jogador]['gif'];
    
    $computador_nome = $opcoes[$escolha_computador]['nome'];
    $computador_gif = $opcoes[$escolha_computador]['gif'];
    
    $resultado = verificarVencedor($escolha_jogador, $escolha_computador);
    $jogou = true;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jo-Ken-Pô (Pedra, Papel e Tesoura)</title>
    <style>

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #f1c40f;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #34495e;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.3);
        }
        .escolha-form {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .btn-escolha {
            background-color: #ecf0f1;
            border: 4px solid #bdc3c7;
            border-radius: 10px;
            padding: 15px 30px;
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-escolha:hover {
            background-color: #f1c40f;
            border-color: #f39c12;
            transform: scale(1.1);
        }
        .resultado-area {
            margin-top: 30px;
            padding: 20px;
            border-top: 2px dashed #7f8c8d;
        }
        .arena {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .jogador-card {
            background: #2c3e50;
            padding: 15px;
            border-radius: 10px;
            width: 250px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .jogador-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .vs {
            font-size: 2rem;
            font-weight: bold;
            color: #e74c3c;
        }
        .alerta-resultado {
            font-size: 2rem;
            font-weight: bold;
            margin-top: 30px;
            padding: 15px;
            border-radius: 8px;
            text-transform: uppercase;
        }
        .vitoria { background-color: #27ae60; color: white; }
        .derrota { background-color: #c0392b; color: white; }
        .empate { background-color: #f39c12; color: white; }
        .btn-jogar-novamente {
            margin-top: 25px;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 25px;
            font-size: 1.2rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-jogar-novamente:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Batalha: Jo-Ken-Pô</h1>
    [cite_start]<p>Escolha sua arma para jogar contra o computador! [cite: 25]</p>

    <form method="POST" class="escolha-form">
        <button type="submit" name="escolha" value="1" class="btn-escolha">✊ Pedra</button>
        <button type="submit" name="escolha" value="2" class="btn-escolha">✋ Papel</button>
        <button type="submit" name="escolha" value="3" class="btn-escolha">✌️ Tesoura</button>
    </form>

    <?php if ($jogou): ?>
        <div class="resultado-area">
            <h2>Resultado da Partida</h2>
            
            <div class="arena">
                <div class="jogador-card">
                    <h3>Você escolheu:</h3>
                    <img src="<?= $jogador_gif ?>" alt="<?= $jogador_nome ?>">
                    <p><strong><?= $jogador_nome ?></strong></p>
                </div>
                
                <div class="vs">VS</div>

                <div class="jogador-card">
                    <h3>Computador escolheu:</h3>
                    <img src="<?= $computador_gif ?>" alt="<?= $computador_nome ?>">
                    <p><strong><?= $computador_nome ?></strong></p>
                </div>
            </div>

            <?php 
                [cite_start]
                $classe_css = "";
                if ($resultado === "Jogador vence") {
                    $classe_css = "vitoria";
                } elseif ($resultado === "Computador vence") {
                    $classe_css = "derrota";
                } else {
                    $classe_css = "empate";
                }
            ?>
            
            <div class="alerta-resultado <?= $classe_css ?>">
                <?= $resultado ?>!
            </div>

            <a href="jokempo.php" class="btn-jogar-novamente">🔄 Jogar Novamente</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
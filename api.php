<?php
// API de Verificação
error_reporting(0);

if (isset($_POST['lista'])) {
    $linha = $_POST['lista'];
    
    // Separa email e senha se necessário
    $dados = explode("|", $linha);
    $email = trim($dados[0]);
    $senha = trim($dados[1]);

    // --- COLOQUE SEU CURL AQUI ---
    // Simulando resposta da API (O index precisa ler a palavra APROVADA ou REPROVADA)
    
    $sucesso = (rand(0, 10) > 5) ? true : false; // Simulação de teste

    if ($sucesso) {
        echo '<span style="color: #10b981;"><b>#APROVADA</b></span> - ' . $linha . ' - [CONTA LIVE]';
    } else {
        echo '<span style="color: #f43f5e;"><b>#REPROVADA</b></span> - ' . $linha . ' - [SENHA INCORRETA]';
    }
}
?>
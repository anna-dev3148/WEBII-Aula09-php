<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "site";

$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$nome = $_POST['nome'];
$email = $_POST['email'];

$comando = "SELECT nome FROM usuarios WHERE nome = '$nome' AND email = '$email'";
$stm = $conexao->prepare($comando);
$stm->execute();

if ($dados = $stm->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION['nome'] = $dados['nome'];
    echo "Login realizado com sucesso!<br><br>";
    echo "<a href='painel.php'>Ir para a página do usuário</a>";
} else {
    echo "Nome ou e-mail incorretos!<br><br>";
    echo "<a href='login.html'>Tentar novamente</a>";
}

$conexao = null;
?>
<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "exemplo";

$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$n = $_GET['nome'];
$i = $_GET['idade'];
$comando = "INSERT INTO `dados` (`id`, `nome`, `idade`) VALUES (NULL, '$n', $i)";

$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Dados salvos!";
} else {
    echo "Erro ao salvar dados!";
}
$conexao = null;
?>
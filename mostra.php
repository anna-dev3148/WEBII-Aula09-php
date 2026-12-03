<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "exemplo";

$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$comando = "SELECT `nome`, `idade` FROM `dados`";

$stm = $conexao->prepare($comando);
$stm->execute();

while ($resultado = $stm->fetch(PDO::FETCH_ASSOC)) {
    echo $resultado['nome'] . " - " . $resultado['idade'] . "<br>";
}

$conexao = null;
?>
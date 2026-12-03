<?php
session_start();

if (isset($_SESSION['nome'])) {
    echo "Olá, " . $_SESSION['nome'] . "! Você está logado.";
} else {
    echo "Você não está logado. Por favor, acesse a <a href='login.html'>página de login</a>.";
}
?>
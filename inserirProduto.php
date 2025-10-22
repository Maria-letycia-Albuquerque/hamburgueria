<?php

include 'conexao.php';

$nome = $_GET['nome_cliente'];

$hamburguer = $_GET['hamburguer'];

$acompanhamento = $_GET['acompanhamento'];

$bebida = $_GET['bebida'];

$descricao = $_GET['descricao'];

$sql = "INSERT INTO produto (nome, hamburguer, acompanhamento, bebida, descricao) VALUES ('$nome_cliente','$hamburguer', '$acompanhamento', '$bebida', '$descricao')";
$conexao->query($sql);
header('Location: principal.php');

?>


<?php 

include 'conexao.php';

$nome = $_GET['nome'];
$tipo = $_GET['tipo'];
$preco = $_GET['preco'];
$descricao = $_GET['descricao'];

$sql = "insert into produto (nome, tipo, preco, descricao) values ('$nome', '$tipo', '$preco', '$descricao')";
$conexao -> query($sql);
header('Location: index.php');

?> 
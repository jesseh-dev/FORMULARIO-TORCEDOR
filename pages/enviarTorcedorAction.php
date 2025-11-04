<?php

echo "<h1> Dados Enviados </h1>";
echo "<p>Torcedor: " . $_POST['nome'] . "</p>";
//echo "<p>Torcedor: {$_POST['nome']} </p>";
echo "<p>CPF: " . $_POST['cpf'] . "</p>";
echo "<p>Quantas vezes comparece no estádio? " . $_POST['frequencia'] . "</p>";

$socioTorcedor = isset($_POST['socio']) ? $_POST ['socio'] : "Não";
echo "<p>Você é Sócio-Torcedor do seu time? " . $socioTorcedor . "</p>";

$camisaOficial = isset($_POST['camisa']) ? $_POST['camisa']  : "Não";
echo "<p>Possuo camisa oficial do meu time? " . $camisaOficial . "</p>";

echo "<p>Time do coração: " . $_POST['times'] . "</p>";



?>
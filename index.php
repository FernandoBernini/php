<?php
// aqui vai o código php//
//Para criar variaveis, usamos o $ com o nome
$nome = "fernando";


echo "<h1 style = 'color:red'>Olá Mundo</h1>";
echo "nome: " . $nome; //o ponto faz a junção de textos com variáveis

// para variaveis de numeros não usar aspas
$anoNascimento = 2006;
//calculos funcionam igual atodas as linguagens
$idade = 2025 - $anoNascimento;
echo "<br> idade: " . $idade;

// o php permite injetar variaveis dentro de textos com aspas duplas
echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";

echo gettype($idade); // mostra a variavel 

echo "<br>";

var_dump($idade);
echo "<br>";
var_dump(is_float($idade));//false
echo "<br>";
var_dump(is_int($idade));//true
echo "<br>";
var_dump(is_string($idade));//false

$numeroComoTexto = "1234";
$numeroConvertido = (int)$numeroComoTexto;

echo $numeroConvertido;


?>

<!-- aqui vai o código html -->
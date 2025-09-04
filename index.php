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

// o php permite inhetar variaveis dentro de textos com aspas duplas
echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";
?>

<!-- aqui vai o código html -->
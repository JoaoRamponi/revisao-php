<title> SITE do João </title>
<?php
echo "Revisao Prova";

$nome = "João";
$nota = "7";

if  ($nota >= 6) {
    echo " Aprovado";
} else {
    echo " Reprovado";
}

for ($i = 1; $i <= 3; $i++) {
    echo " Rodada$i";
}
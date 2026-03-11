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

$x = 0;
while ($x <= 15) {
    echo "$x João Lindo ";
    $x++;
}

for ($i = 1; $i <= 100; $i++) {
    echo "$i For e melhor que While, ";
}

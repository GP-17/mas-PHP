<?php
// Pirámide de Asteriscos
?>

<hr>
<nav>
    <a href="lista_invertida.php">Lista Invertida</a> | 
    <a href="suma_pares.php">Suma Pares</a> | 
    <a href="frecuencia_caracteres.php">Frecuencia Caracteres</a> | 
    <a href="piramide.php">Pirámide</a>
</nav>
<hr>

<?php
$filas = 5;

for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $filas - $i; $j++) {
        echo "&nbsp;&nbsp;";
    }
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        echo "*";
    }
    echo "<br>";
}
?>
<?php
// Suma de Números Pares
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
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$suma = 0;

foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        $suma += $num;
    }
}

echo "La suma de los números pares es: $suma";
?>
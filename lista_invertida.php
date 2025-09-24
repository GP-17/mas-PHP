<?php
// Lista Invertida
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
$numeros = [1, 2, 3, 4, 5];
$invertida = array_reverse($numeros);

echo "Lista original: ";
print_r($numeros);

echo "<br>Lista invertida: ";
print_r($invertida);
?>
<?php
// Frecuencia de Caracteres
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
$cadena = "programacion en php";
$frecuencia = [];

for ($i = 0; $i < strlen($cadena); $i++) {
    $caracter = $cadena[$i];
    if ($caracter != " ") {
        if (isset($frecuencia[$caracter])) {
            $frecuencia[$caracter]++;
        } else {
            $frecuencia[$caracter] = 1;
        }
    }
}

echo "Frecuencia de caracteres en la cadena:<br>";
foreach ($frecuencia as $caracter => $cantidad) {
    echo "'$caracter' => $cantidad<br>";
}
?>
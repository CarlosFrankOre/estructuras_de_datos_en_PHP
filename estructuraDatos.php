<?php
//Programa que tome un array de números y devuelva una nueva lista que contenga los mismos elementos en orden inverso
function invertirArray($array)
{
    $arrayInvertido = [];
    for ($i = count($array) - 1; $i >= 0; $i--) {
        $arrayInvertido[] = $array[$i];
    }
    return $arrayInvertido;
}
$array = [1, 2, 3, 4, 5];
$arrayInvertido = invertirArray($array);
print ("<b>Ejercicio 1:  Problema de Lista Invertida:</b><br>");
print ("La lista original es: " . implode(", ", $array) . "<br>");
print ("La lista invertida es: " . implode(", ", $arrayInvertido) . "<br><br>");

//Script que sume todos los números pares en un array de números enteros.
    function sumarPares($array)
    {
        $suma = 0;
        foreach ($array as $numero) {
            if ($numero % 2 == 0) {
                $suma += $numero;
            }
        }
        return $suma;
    }

    $arrayNumeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $sumaPares = sumarPares($arrayNumeros);
    print ("<b>Ejercicio 2:  Problema de Suma de Números Pares:</b><br>");
    print ("La lista original es: " . implode(", ", $arrayNumeros) . "<br>");
    echo "La suma de los números pares es: " . $sumaPares . "<br><br>";

    //Función que tome una cadena de texto y devuelva un array asociativo que muestre la frecuencia de cada carácter en la cadena.
    function contarFrecuenciaCaracteres($cadena) {
    $frecuencia = [];
    $caracteres = str_split($cadena);
    foreach ($caracteres as $caracter) {
        if (isset($frecuencia[$caracter])) {
            $frecuencia[$caracter]++;
        } else {
            $frecuencia[$caracter] = 1;
        }
    }
    return $frecuencia;
}

$cadenaTexto = "PHP y MySQL";
$frecuenciaCaracteres = contarFrecuenciaCaracteres($cadenaTexto);
print("<b>Ejercicio 3:  Problema de Frecuencia de Caracteres:</b><br>");
print("La cadena original es: " . $cadenaTexto . "<br>");
print("La frecuencia de cada carácter es:<br>");
foreach ($frecuenciaCaracteres as $caracter => $cantidad) {
    print("El carácter '" . $caracter . "' aparece " . $cantidad . " veces.<br>");
}

//Programa que utilice bucles anidados para imprimir un patrón de asteriscos en forma de pirámide.
function imprimirPiramide($altura) {
    for ($i = 1; $i <= $altura; $i++) {
        // Imprimir espacios en blanco
        for ($j = $i; $j < $altura; $j++) {
            echo "&nbsp;";
        }
        // Imprimir asteriscos
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "<br>";
    }
}

$alturaPiramide = 5;
print("<br><b>Ejercicio 4:  Problema de Pirámide de Asteriscos:</b><br>");
imprimirPiramide($alturaPiramide . "<br>");

//Segunda forma de pirámide de asteríscos, de forma centrada
function imprimirPiramideCentrada($altura) {
  $ancho_total = (2 * $altura - 1);
  $piramide_string = ""; // Cadena para construir la pirámide

  for ($i = 1; $i <= $altura; $i++) {
    $asteriscos = str_repeat("*", (2 * $i - 1));
    $linea_centrada = str_pad($asteriscos, $ancho_total, " ", STR_PAD_BOTH);
    $piramide_string .= $linea_centrada . "\n";
  }
  
  // Imprimir toda la pirámide dentro de la etiqueta <pre>
  echo "<pre>";
  echo $piramide_string;
  echo "</pre>";
}

// Ejemplo de uso
$altura_piramide = 5;
print("<br><b>Ejercicio 4:  Problema de Pirámide de Asteriscos CENTRADA:</b><br>");
imprimirPiramideCentrada($altura_piramide);
?>
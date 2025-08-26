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
?>
<?php

// ejercicio 1 mostrar tu nombre

function mostrar_nombre($nombre) {
    echo "Mi nombre es " . $nombre;
}

mostrar_nombre("Edgar");
echo "<br>";

// ejercicio 2 Función que reciba un número y muestre su cuadrado

function cuadrado($numero) {
    echo "El cuadrado es: " . ($numero * $numero);
}

cuadrado(6);
echo "<br>";

// ejercicio 3 Función que reciba dos números y muestre el mayor

function mayor($dato1, $dato2) {
    if ($dato1 > $dato2) {
        echo "El numero mayor es: " . $dato1 . "<br>";
    } else {
        echo "El numero mayor es: " . $dato2 . "<br>";
    }
}

mayor(15, 56);

// ejercicio 4 determoibe si un número es par o impar

function par_impar($numero) {
    if ($numero % 2 == 0) {
        echo "Es par";
    } else{
        echo "Es impar";
    }
}

par_impar(9);
echo "<br>";

// ejercicio 5 función que convierta grados Celsius a Fahrenheit.

function convertir($celcius) {
    $Fahrenheit = ($celcius * 9/5) + 32;
    echo "La temperatura es: " . $Fahrenheit;
}

convertir(20);
echo "<br>";

// ejercicio 6 calcule el promedio de 4 notas.

function promedio($nota1, $nota2, $nota3, $nota4) {
    $prom = ($nota1 + $nota2 + $nota3 + $nota4) / 4;
    echo "El promedio es: " . $prom;
}

promedio(15, 18, 20, 17);
echo "<br>";

// ejercicio 7 función que reciba un texto y lo convierta a mayúsculas.

function convertir_mayúscula() {
    echo strtoupper("Bienvenidos al curso de php");
}

convertir_mayúscula();
echo "<br>";

// ejercicio 8 calcule el área de un triángulo.

function área_triángulo($base, $altura) {
    $área = ($base * $altura) / 2;
    echo "El área total es: " . $área;
}

área_triángulo(8, 10);
echo "<br>";

//ejercicio 9 determine si una persona es mayor de edad.

function mayor_edad($edad) {
    if ($edad >= 18) {
        echo "Es mayor de edad<br>";
    } else {
        echo "No es mayor de edad<br>";
    }
}

mayor_edad(20);

// ejercicio 10 función que reciba un array y muestre todos sus elementos.

function mostrar_array($datos) {
    foreach ($datos as $valor) {
        echo $valor . "<br>";
    }
}

$frutas = ["Manzana", "Pera", "Uva", "Fresa", "Mango", "Papaya"];

mostrar_array($frutas);

// ejercicio 11 calcule factorial de un número.

function factorial($numero) {
    $resultado = 1;

    for($i = 1; $i <= $numero; $i++) {
        $resultado = $resultado * $i;
    }

    echo "Factorial es: " . $resultado;
}

factorial(6);
echo "<br>";

// ejercicio 12 determine si un número es primo.

function es_primo($numero) {
    $contador = 0;

    for ($i = 1; $i <= $numero; $i++) {
        if ($numero % $i == 0) {  // Si el residuo es 0, significa que la división es exacta.
            $contador++; // Cada vez que el número divide exacto, el contador aumenta.
        }
    }

    // Un número primo solo tiene 2 divisores el 1 y él mismo.
    if ($contador == 2) {
        echo "Es un número primo";
    } else {
        "No es un número primo";
    }
}

es_primo(7);
echo "<br>";

// ejercicio 13 función que genere la serie Fibonacci.

function fibonacci($limite) {

    $a = 0;
    $b = 1;

    for ($i = 1; $i <= $limite; $i++) {

        echo $a . " ";

        $c = $a + $b;
        $a = $b;
        $b = $c;
    }
}

fibonacci(10);
echo "<br>";


// ejercicio 14 reciba usuario y contraseña y valide acceso.

function acceso($usuario, $clave) {
    if ($usuario == "Desarrollador" && $clave == @123) {
        echo "Tienes acceso";
    } else {
        echo "No tienes acceso";
    }
    
}

acceso("Desarrollador", @123);
echo "<br>";


// ejercicio  15 Crear una calculadora usando funciones separadas:

function sumar($numero1, $numero2) {
    return $numero1 + $numero2;
}

function restar($numero1, $numero2) {
    return $numero1 - $numero2;
}

function multiplicar($numero1, $numero2) {
    return $numero1 * $numero2;
}

function dividir($numero1, $numero2) {
    return $numero1 / $numero2;
}

echo "Suma " . sumar(20, 5) . "<br>";
echo "Resta " . restar(20, 5) . "<br>";
echo "Multiplicación " . multiplicar(20, 5) . "<br>";
echo "División " . dividir(20, 5) . "<br>";


?>
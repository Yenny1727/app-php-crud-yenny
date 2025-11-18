<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>PHP Básico😁</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body style="background-image: url('https://img.freepik.com/foto-gratis/mancha-acuarela-plana-papel_23-2149061991.jpg?semt=ais_hybrid&w=740&q=80'); background-size: cover; background-repeat: no-repeat; background-attachment: fixed;">

  <h1>PHP Básico🐱</h1>

  <hr>
  <section>
    <h2>Variables</h2>

    <?php

      $nombre = "Yenny Cortez🌺<br>"; //PHP

      //string nombre = "Yenny danitza"; //JAVA

      //nombre ="Yenny danitza"; //PYTHON

      echo "nombre: ". $nombre;
      $edad = 30;
      echo "Edad: ". $edad. "<br>";

      $profesor = true;
      echo "Es profesor?:". $profesor ."<br>";
      $talla = 1.59;
      echo "edad: " . $talla . "<br>"
    ?>

    <h2>Constantes😁</h2>
    <?php
    define("PI", 3.141516);
    echo "Valor de PI: ".PI. "<br>";
    ?>

  </section>

  <hr>

  <section>
    <h2>Control de flujo</h2>
    <?php

    $hora = "14:15";
    date_default_timezone_set('America/Lima');
    $hora_actual = date("H:i");
    echo "Hora actual: " . $hora_actual . "<br>";

    ?>


  </section>
  <hr>
  <section>

    <h2 style="font-family: cursive; color: hotpink; font-style: italic;">OPERADORES😸</h2>
    <hr>

    <?php
    echo "<h4>Operadores Lógicos</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $edad = 20;
    $tieneDNI = true;
    if ($edad >= 18 && $tieneDNI) echo "Puede votar <br>";



    echo "<h4>Ejemplo 2</h4>";
    $edad = 15;
    $tieneLicencia = true;
    $tieneMultas = false;

    if ($edad >= 18 && $tieneLicencia && !$tieneMultas) {
    echo "Puede conducir sin problemas <br>";
    } else {
    echo "No puede conducir 😢<br>";

    }

    echo "<h4>Operadores de Asignación</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $x = 10;
    $x += 5;
    echo "x += 5 → ".$x."<br>";


    echo "<h4>Ejemplo 2</h4>";
    $sueldo = 1000;
    $sueldo -= 200;
    echo "Sueldo después de descuento: $sueldo<br>";



    echo "<h4>Operadores Aritméticos</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $num1 = 8;
    $num2 = 3;
    echo "Suma: ".$num1 + $num2."<br>";
    echo "Resta: ".$num1 - $num2."<br>";
    echo "Multiplicación: ".$num1 * $num2."<br>";
    echo "División: ".$num1 / $num2."<br>";



    echo "<h4>Ejemplo 2</h4>";
    $base = 8;
    $altura = 5;
    $area = ($base * $altura) / 2;
    echo "Área del triángulo: $area<br>";


    echo "<h4>Operadores Incremento y Decremento</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $y = 5;
    echo "Valor inicial: $y<br>";
    echo "Incremento (++y): ".++$y."<br>";
    echo "Decremento (--y): ".--$y."<br>";

    echo "<h4>Ejemplo 2</h4>";
    $nivel = 10;
    echo "Nivel actual: $nivel<br>";
    $nivel--;
    echo "Nivel después de perder: $nivel<br>";

    ?>
  </section>

  <hr>

  <section>
    <h2 style="font-family: cursive; color: hotpink; font-style: italic;">CONTROL DE FLUJO🌺</h2>
    <hr>

    <?php

    echo "<h4>IF - ELSE</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $edad = 14;
    if($edad >= 18){
      echo "Eres mayor de edad.<br>";
    } else {
      echo "Eres menor de edad.<br>";
    }


    echo "<h4>Ejemplo 2</h4>";
    $llueve = false;
    if ($llueve) echo "Lleva paraguas ☔<br>";
    else echo "Buen día para salir ☀️<br>";


    echo "<h4>IF ELSEIF ELSE</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $nota = 05;

    if($nota >= 17){
      echo "Excelente.<br>";
    } elseif($nota >= 13){
      echo "Aprobado.<br>";
    } else {
      echo "Desaprobado.<br>";

    }

    echo "<h4>Ejemplo 2</h4>";
    $hora = 19;
    if ($hora < 12) echo "Buenos días 🌞<br>";
    elseif ($hora < 18) echo "Buenas tardes 🌤️<br>";
    else echo "Buenas noches 🌙<br>";

    echo "<h4>SWITCH</h4>";
    echo "<h4>Ejemplo 1</h4>";
    date_default_timezone_set('America/Lima');
    $dia = date("l");

  switch($dia){
  case "Monday": echo "Hoy es Lunes 😊"; break;
  case "Tuesday": echo "Hoy es Martes 💪"; break;
  case "Wednesday": echo "Hoy es Miércoles 🐫"; break;
  case "Thursday": echo "Hoy es Jueves ⚡"; break;
  case "Friday": echo "Hoy es Viernes 🎉"; break;
  case "Saturday": echo "Hoy es Sábado 😎"; break;
  case "Sunday": echo "Hoy es Domingo 😴"; break;
  default: echo "Día desconocido";

   }

    echo "<h4>Ejemplo 2</h4>";
    $mes = date("F");
    switch($mes){
      case "Enero": echo "Inicio de año 🎆<br>"; break;
      case "Julio": echo "Mitad del año 🗓️<br>"; break;
      case "Diciembre": echo "Navidad 🎄<br>"; break;
      default: echo "Mes común pero bonito 💐<br>";

    }

    ?>

  </section>
  <hr>

  <section>
    <h2 style="font-family: cursive; color: hotpink; font-style: italic;">BUCLES😜</h2>
    <hr>

    <?php

    echo "<h4>FOR</h4>";
    echo "<h4>Ejemplo 1</h4>";
    for($i=1; $i<=10; $i++){
      echo "Número: $i <br>";
    }

    echo "<h4>Ejemplo 2</h4>";
    for($i = 10; $i >= 5; $i--){
      echo "Cuenta regresiva: $i <br>";
    }

    echo "<h4>WHILE</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $num = 10;
    $i = 1;

    while($i <= 10){
    echo "$num x $i = " . ($num * $i) . "<br>";
    $i++;

    }

     echo "<h4>Ejemplo 2</h4>";
      $k = 2;
      while($k <= 6){
      echo "Número par: $k <br>";
      $k += 2;

    }


     echo "<h4>FOR-EACH</h4>";
     echo "<h4>Ejemplo 1</h4>";
    $frutas = ["Manzana", "Pera", "Uva"];
    foreach($frutas as $f){
      echo "Fruta: $f <br>";

    }

    echo "<h4>Ejemplo 2</h4>";
    $animales = ["Perro", "Gato", "Conejo", "Loro"];
    foreach($animales as $animal){
      echo "Animal: $animal <br>";
    }

    ?>
  </section>
  <hr>

  <section>

    <h2 style="font-family: cursive; color: hotpink; font-style: italic;">FUNCIONES🌷</h2>
    <hr>
    <?php

    echo "<h4>Funciones con Parámetros</h4>";
    echo "<h4>Ejemplo 1</h4>";
    function saludar($nombre){
      echo "Hola, $nombre 💖<br>";

    }

    saludar("Diego");
    echo "<h4>Ejemplo 2</h4>";
    function despedir($nombre){
      echo "Adiós, $nombre 👋<br>";

    }

    despedir("Yenny");
     echo "<h4>Funciones con Retorno</h4>";
     echo "<h4>Ejemplo 1</h4>";

    function sumar($a, $b){
      return $a + $b;

    }

    $resultado = sumar(50, 50);
    echo "La suma es: $resultado<br>";
    echo "<h4>Ejemplo 2</h4>";
    function areaCirculo($radio){
      return 3.1416 * ($radio * $radio);
    }
    echo "Área del círculo: ".areaCirculo(4)."<br>";
    ?>

  </section>
  <hr>

  <section>

    <h2 style="font-family: cursive; color: hotpink; font-style: italic;">ARREGLOS😉</h2>
    <hr>

    <?php

    echo "<h4>Arreglo Indexado</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $colores = ["Rojo", "Verde", "Azul"];
    echo "Tercer color  : ".$colores[2]."<br>";


    echo "<h4>Ejemplo 2</h4>";
    $numeros = [5, 10, 15, 20];
    echo "Cuarto  número: ".$numeros[3]."<br>";


    echo "<h4>Arreglo Asociativo</h4>";
    echo "<h4>Ejemplo 1</h4>";
    $persona = ["nombre" => "Yenny", "edad" => 19, "ciudad" => "Puno"];
    echo "Nombre: ".$persona["nombre"]."<br>";
    echo "Edad: ".$persona["edad"]."<br>";
    echo "Ciudad: ".$persona["ciudad"]."<br>";



    echo "<h4>Ejemplo 2</h4>";
    $auto = ["marca"=>"Toyota", "modelo"=>"Corolla", "año"=>2022];
    echo "Auto: ".$auto["marca"]." ".$auto["modelo"]."<br>";

    ?>

  </section>
</body>

</html>


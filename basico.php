<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Básico😁</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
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
    
</body>
</html>
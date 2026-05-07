<?php

require_once 'Docente.php';
require_once 'Alumnos.php';

// Docentes
$docente1 = new Docente(
    "Roberto",
    "Solis",
    "Robles",
    45,
    "Sistemas",
    "M.C.",
    15
);

$docente2 = new Docente(
    "Ana",
    "Lopez",
    "Martinez",
    38,
    "Matemáticas",
    "Dr.",
    10
);

$docente3 = new Docente(
    "Carlos",
    "Ramirez",
    "Torres",
    50,
    "Electrónica",
    "Ing.",
    20
);

$docente4 = new Docente(
    "Lucía",
    "Fernandez",
    "Ruiz",
    42,
    "Industrial",
    "Mtra.",
    12
);

// Alumnos
$alumno1 = new Alumno(
    "Alonso",
    "Lira",
    "Espinoza",
    20,
    "Sistemas",
    9.3,
    5
);

$alumno2 = new Alumno(
    "María",
    "Gomez",
    "Perez",
    19,
    "Matemáticas",
    8.7,
    3
);

$alumno3 = new Alumno(
    "Luis",
    "Hernandez",
    "Santos",
    21,
    "Electrónica",
    9.0,
    6
);

$alumno4 = new Alumno(
    "Fernanda",
    "Castro",
    "Molina",
    18,
    "Industrial",
    8.9,
    2
);

// Mostrar nombres
echo "<h2>Docentes</h2>";

echo $docente1->obtenerNombreCompleto() . "<br>";
echo $docente2->obtenerNombreCompleto() . "<br>";
echo $docente3->obtenerNombreCompleto() . "<br>";
echo $docente4->obtenerNombreCompleto() . "<br>";

echo "<h2>Alumnos</h2>";

echo $alumno1->obtenerNombreCompleto() . "<br>";
echo $alumno2->obtenerNombreCompleto() . "<br>";
echo $alumno3->obtenerNombreCompleto() . "<br>";
echo $alumno4->obtenerNombreCompleto() . "<br>";

// Modificaciones
$docente1->cambiarGradoAcademico("Dr.");
$docente1->cambiarAntiguedad(18);

$alumno1->cambiarPromedio(9.8);
$alumno1->cambiarSemestre(6);

// Mostrar cambios
echo "<h2>Cambios realizados</h2>";

echo "Docente actualizado: "
    . $docente1->obtenerNombreCompleto()
    . " | Antigüedad: "
    . $docente1->obtenerAntiguedad()
    . " años <br>";

echo "Alumno actualizado: "
    . $alumno1->obtenerNombreCompleto()
    . " | Promedio: "
    . $alumno1->obtenerPromedio()
    . " | Semestre: "
    . $alumno1->obtenerSemestre()
    . "<br>";

?>
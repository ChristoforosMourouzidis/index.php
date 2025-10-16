<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="index.css" type="text/css">
    <title>Demo</title>

</head>
<body>


<h1>Recomended Movies</h1>

<?php
$movies = [
        [
                "name" => "Oppenheimer",
                "director" => "Christopher Nolan",
                "publishedOnYear" => "2023"
        ],

        [
                "name" => "Barbie",
                "director" => "Jim Barbie",
                "publishedOnYear" => "2023"
        ],

        [
                "name" => "Filmxy",
                "director" => "Christopher Nolan",
                "publishedOnYear" => "2021"
        ]
] //Assotiatives Array

?>

<?php

function filteredMovies($movies, $director)
{
    $filteredMovies = []; //Anlegen eines neuen Arrays

    foreach ($movies as $movie) { //Geht vom Array movies jedes Element ($movie) durch
        if ($movie["director"] === $director) { //Von den Elementen wird dann der Schlüssel director mit $director verglichen
            $filteredMovies[] = $movie; //Wenn die geschehen ist, wird im neuen Array alle zutreffenden Arrays vom
            //Array gespeichert
        }
    }
    return $filteredMovies; //Das Array wird am ende wieder Zurückgegeben
}

?>

<ul>
    <?php foreach (filteredMovies($movies, "Christopher Nolan") as $movie) : ?>
    <!-- Im foreach wird die methode ausgeführt, in dem Fall wird dann das Array das ausgegeben wird durchgegangen
    und als $movie gespeichert-->

        <li>
            <?= $movie["name"]; ?> (<?= $movie["publishedOnYear"]; ?>) By <?= $movie["director"]; ?>
            <!-- in dieser Liste wird folgendes ausgegeben: Name des Films, das Jahr, indem es veröffentlicht wurde
            und der Name des Direktors
        </li>

    <?php endforeach; ?>
</ul>

</body>
</html>




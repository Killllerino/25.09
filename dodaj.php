<html>
<head>
    <meta charset="UTF-8">
    <title>Dodawanie filmu</title>
</head>
<body>
<?php
$pol = mysqli_connect("localhost","root","","dane") or die("błąd połączenia bazy");

$tytul = $_POST['tytul'];
$gatunek = $_POST['gatunek'];
$rok = $_POST['rok'];
$ocena = $_POST['ocena'];

$sql = "INSERT INTO filmy (tytul, gatunek, rok, ocena) VALUES ('$tytul', '$gatunek', '$rok', '$ocena')";

if (mysqli_query($pol, $sql)) {
    echo "Film " . $tytul . " został dodany do bazy";
} else {
    echo "Błąd: " . mysqli_error($pol);
}

mysqli_close($pol);
?>
</body>
</html>
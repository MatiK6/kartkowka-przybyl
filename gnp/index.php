<?php
session_start();

include "./config.php";

if (!isset($_POST['db_user'])) {
    header("Location: formularz.php");
    exit;
}

$db_user = $_POST['db_user'];
$db_pass = $_POST['db_pass'];
$db_name = $_POST['db_name'];
$db_host = "localhost";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);



$q = "SELECT countries.name
FROM countries, country_languages, languages
WHERE countries.country_id = country_languages.country_id
AND country_languages.language_id = languages.language_id
AND languages.language = 'English'";
$r = mysqli_query($conn, $q);

while ($row = mysqli_fetch_assoc($r)) {
    echo $row['name'] . "<br>";
}

mysqli_close($conn);
?>
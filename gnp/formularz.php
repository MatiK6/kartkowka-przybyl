<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
</head>
<body>

<form method="POST" action="index.php">
    <label>User DB:</label><br>
    <input type="text" name="db_user" required><br>

    <label>Hasło DB (może być puste):</label><br>
    <input type="text" name="db_pass"><br>

    <label>Nazwa bazy:</label><br>
    <input type="text" name="db_name" required><br><br>

    <button type="submit">Zaloguj</button>
</form>



<h3>Tworzenie użytkownika MySQL</h3>

<form method="POST" action="formularz.php">
    <input type="text" name="nazwa"><br>
    <input type="text" name="haslo"><br><br>

    <button type="submit">Utwórz usera</button>
</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "mysql");

if (!$conn) {
    die("Błąd połączenia");
}

if (isset($_POST['nazwa']) && isset($_POST['haslo'])) {

    $nazwa = $_POST['nazwa'];
    $haslo = $_POST['haslo'];

    $q = "CREATE USER '$nazwa'@'localhost' IDENTIFIED BY '$haslo'";
    mysqli_query($conn, $q);

    $q2 = "GRANT ALL PRIVILEGES ON *.* TO '$nazwa'@'localhost'";
    mysqli_query($conn, $q2);

}

?>

</body>
</html>
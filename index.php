<?php
    session_start();

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "work";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: ".mysqli_connect_error());
    }
    echo "Connected successfully";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Work</title>
    <link rel="stylesheet" href="./styles.css">
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
</head>
<body align="center">
    <h1>Praca</h1>
    <a href="index.html">Employee Data</a>
    <a href="index.html">Work Data</a>
    <a href="index.html">Salary Data</a>
    <a href="index.html">User</a>
    
    <h2>Employee Data</h2>
    <table>
        <tr>
            <th>id</th>
            <th>id_salary</th>
            <th>first_name</th>
            <th>last_name</th>
            <th>PESEL</th>
            <th>occupation</th>
        </tr>
        <tr>
            <td>1</td>
            <td>1</td>
            <td>Henry</td>
            <td>Smellick</td>
            <td>315135135</td>
            <td>Administrator</td>
        </tr>
        <tr>
            <td>2</td>
            <td>2</td>
            <td>Berny</td>
            <td>Shmellick</td>
            <td>315135135</td>
            <td>HR Manager</td>
        </tr>
        <tr>
            <td>3</td>
            <td>3</td>
            <td>Billy</td>
            <td>Bobbins</td>
            <td>315135135</td>
            <td>Investment Advisor</td>
        </tr>
    </table>
</body>
<footer>
    Made with love and Visual Studio Code's blood.
</footer>
</html>
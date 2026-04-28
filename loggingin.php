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


    if (!empty($_POST) ) {
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $con = new mysqli($db_host, $db_user, $db_pass, $db_name);
            $stmt = $con->prepare("SELECT * FROM user WHERE username = ?");
            $stmt->bind_param('s', $_POST['username']);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_object();

            if ( password_verify( $_POST['password'], $user->password ) ) {
                $_SESSION['user_id'] = $user->ID;
            }
        }
}
?>
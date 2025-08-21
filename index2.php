<?php

const host = "localhost";
const name = "root";
const pass = "";
const dbname = "estudo";


$conn = mysqli_connect(host, name, pass, dbname);

if (!$conn):
    die("Connection failed" . mysqli_connect_error());
endif;

if (isset($_POST["name"]) && isset($_POST["email"]) &&  isset($_POST["password"])):
    if (!empty($_POST["name"]) && !empty($_POST["email"]) &&  !empty($_POST["password"])):
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $id = $_POST["id"];

        if (isset($_POST["create"])):
            $queryInsert = "INSERT INTO info (name, email, password) VALUES  ('$name', '$email', '$password')";
            $resultInsert = $conn->query($queryInsert);

            if ($resultInsert):
                echo "Added";
            else:
                echo "Error to add";
            endif;
        endif;


        if (isset($_POST["edit"])):
            if (!empty($_POST["name"]) && !empty($_POST["email"]) &&  !empty($_POST["password"])):
                $sql = "UPDATE info SET name='$name', email='$email', password='$password' WHERE id=$id";
                $resultEdit = $conn->query($sql);
            endif;
        endif;

    else:
        echo "The field cannot be blank / unfilled";
    endif;
endif;

if (isset($_GET["id"]) && isset($_GET["action"])):
    $id = $_GET["id"];
    $action = $_GET["action"];

    if ($action == "delete"):
        $sqlDel = "DELETE FROM info WHERE id=$id";
        $resultDel = $conn->query($sqlDel);
    endif;
endif;

?>




<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>study</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        body {
            display: flex;
            justify-content: space-around;
            background: red;
        }
    </style>
</head>

<body>
    <form method="POST">
        <input type="hidden" name="create">
        <label for="name">Name</label>
        <input name="name" id="name" type="text" placeholder="name: ">
        <br>
        <label for="email">Email</label>
        <input type="email" id="email" name="email">
        <br>
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <br>
        <button type="submit">submit</button>
    </form>

    <div class="show__info">

        <?php
        $sql = "SELECT * FROM info";
        $result = $conn->query($sql);

        if ($result->num_rows <= 0):
            echo "0 results";
        endif;
        ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <h2>Name: <?= $row["name"]; ?> </h2>
            <h2>Email: <?= $row["email"]; ?> </h2>
            <h2>Password: <?= $row["password"]; ?> </h2>
            <a href="?id=<?= $row["id"] ?>&action=delete">Exluir</a>
            <a href="editar.php?id=<?= $row["id"] ?>">Editar</a>

        <?php endwhile; ?>
    </div>
</body>

</html>
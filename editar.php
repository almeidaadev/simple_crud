<?php

const host = "localhost";
const name = "root";
const pass = "";
const dbname = "estudo";

$conn = mysqli_connect(host, name, pass, dbname);

if (!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

if (isset($_POST["edit"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "UPDATE info SET name='$name', email='$email', password='$password' WHERE id=$id";
    $result = $conn->query($sql);

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao atualizar";
    }
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM info WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("Registro não encontrado");
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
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
    <h1>Editar Registro</h1>
    <form action="editar.php?id=<?= $row['id'] ?>" method="POST">
        <input type="hidden" name="edit">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label for="name">Name</label>
        <input name="name" id="name" type="text" value="<?= $row['name'] ?>">
        <br>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= $row['email'] ?>">
        <br>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" value="<?= $row['password'] ?>">
        <br>
        <button type="submit">Salvar</button>
    </form>
</body>

</html>
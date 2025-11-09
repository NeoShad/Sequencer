<?php
include "../DB/DBConn.php";
include "../Classes/user.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Style/style.css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>
<body class="bg-dark">
    <div class="container mt-5"  style="width: 500px;">
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <span><h3>Регистрация</h3></span>
            <div>
              <input class="item flex-row rounded-3 p-1 mt-1 ms-3" style="width: 450px;" placeholder="name" name="name">
              <input class="item flex-row w-40 rounded-3 p-1 mt-1 ms-3" style="width: 210px;" placeholder="password" type="password" name="password">
              <input class="item flex-row w-40 rounded-3 p-1 mt-1 ms-4" style="width: 210px;" placeholder="confirm password" type="password" name="corPassword">
              <input class="item flex-row rounded-3 p-1 mt-1 ms-3" type="file" name="avatar" accept="image/*">
            </div>
        <div class="controls">
        <a class="btn btn-success" href="../Views/auth.php">Вход</a>
        <a class="btn btn-secondary" href="../index.php">На главный экран</a>
        <button class="btn btn-primary ms-2" type="submit">Зарегистрироваться</button>
        </div>
    </div>
    <?php

    if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['name']) and isset($_POST['password']) and $_POST['password'] == $_POST['corPassword']) {
        $_name = $_POST['name'];
        $_password = $_POST['password'];
        $avatarPath = null;

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../Resources/';
            
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $file = $_FILES['avatar'];
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . $fileExtension;
            $filePath = $uploadDir . $fileName;

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($file['type'], $allowedTypes)) {
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    $avatarPath = $filePath;
                }
            }
        }

        $user = new User(null, $_name, password_hash($_password, PASSWORD_DEFAULT), null, null, $avatarPath, null);

        try {
        $query = "SELECT id FROM users WHERE name = :name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $user->Name);
        $stmt->execute();  
        
        if ($stmt->fetch()) {
        echo "<p class='text-danger'>Пользователь уже существует</p>";
        }             
        else{
            $query = "INSERT INTO users (name, password, description, tags, avatar_path, admin) VALUES (:name, :password, :description, :tags, :avatar_path, :admin)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $user->Name);
            $stmt->bindParam(':password', $user->Password);
            $stmt->bindParam(':description', $user->Description);
            $stmt->bindParam(':tags', $user->Tags);
            $stmt->bindParam(':avatar_path', $user->Path);
            $stmt->bindParam(':admin', $user->Admin);

            if ($stmt->execute()) {
            session_start();

            $_SESSION['user_name'] = $_name;
            header("Location: ../index.php");
            exit();
            }
        }
    } catch (PDOException $e) {
        echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
    }
}
    ?>
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
    <script src="../Script/script.js"></script>
</body>
</html>
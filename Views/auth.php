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
    <div class="container mt-5"  style="width: 450px;">
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <span><h3>Вход</h3></span>
            <div>
              <input class="item flex-row w-40 rounded-3 p-1 mt-1" placeholder="name" name="name">
              <input class="item flex-row w-40 rounded-3 p-1 mt-1 ms-3" placeholder="password" type="password" name="password">
            </div>
        <div class="controls">
        <a class="btn btn-warning" href="../Views/regis.php">Регистрация</a>
        <a class="btn btn-secondary" href="../index.php">На главный экран</a>
        <button class="btn btn-primary ms-3" type="submit">Войти</button>
    </div>
    </div>
    <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['name']) and isset($_POST['password'])) {
        $_name = $_POST['name'];
        $_password = $_POST['password'];

        $user = new User(null, $_name, password_hash($_password, PASSWORD_DEFAULT));

        try{
        $query = "SELECT id, password FROM users WHERE name = :name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $user->Name);
        $stmt->execute();
        $authUser = $stmt->fetch();
        
        if (!$authUser) {
        echo "<p class='text-danger'>Пользователь не существует</p>";
        }
        
        
        if (password_verify($_POST['password'], $authUser['password'])) {
            session_start();
            $_SESSION['user_name'] = $_name;

                    try{
        $query = "SELECT admin FROM users WHERE name = :name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $user->Name);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        $check = (bool)$admin['admin'];


        if ($check) {        
            $_SESSION['admin'] = true;    
        }

        }
        catch(PDOException $e){
        echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
        }
        
            header("Location: ../index.php");
            exit();

            
        }
        else{
            echo "<p class='text-danger'>Неверный пароль</p>";
        }
        }
        catch(PDOException $e){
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
    <script src="../Sequencer/Script/script.js"></script>
</body>
</html>
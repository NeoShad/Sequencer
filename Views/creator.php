<?php
include "../DB/DBConn.php";
include "../Classes/pattern.php";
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


    <div class="container"  style="width: 600px;">            
        <span><h3>Публикация паттерна</h3></span>
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <div>
                <input class="item flex-row rounded-3 p-1" placeholder="name" name="name">
                <input class="item flex-row text-light rounded-3 ms-3 p-1" type="file" id="pattern_file" name="pattern_file" accept=".json">
                <div class="flex-column">
                    <textarea class="item flex-row mt-2 rounded-3 p-1" style="width: 500px; height: 350px;"  name="description" placeholder="desc"></textarea>
                </div>
            </div>
        <div class="controls">
        <button class="btn btn-primary" type="submit">Опубликовать</button>
        </form>
            <a class="btn btn-primary" href="../index.php">На главный экран</a>
        </div>
    </div>
        <?php
        session_start();

      if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $_name = $_POST['name'];
        $_author = $_SESSION["user_name"];
        $_userid = $_SESSION["user_id"];  
        $json_data = $_FILES['pattern_file'] ?? null;
        $_description = $_POST['description'];

        $patternJson = file_get_contents($json_data['tmp_name']);

        $pattern = new Pattern(null, $_name, $_author, $_userid, $patternJson, $_description);

        try{
            $query = "INSERT INTO patterns (name, author, user_id, pattern_data, description) VALUES (:name, :author, :user_id, :pattern_data::jsonb, :description)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $pattern->Name);
            $stmt->bindParam(':author', $pattern->Author);
            $stmt->bindParam(':user_id', $pattern->UserId);
            $stmt->bindParam(':pattern_data', $pattern->Data);
            $stmt->bindParam(':description', $pattern->Description);

            if ($stmt->execute()) {
                echo "<p class='text-center'>Паттерн успешно добавлен!</p>";
            }
        }
        catch(PDOException $e){
            echo "<p>" . htmlspecialchars($pattern->Data) ."</p>";
            echo "<div>";
            echo "<p>Ошибка, повторите попытку". $e->getMessage() ."</p>";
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
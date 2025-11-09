<?php
include "../DB/DBConn.php" ;
include "../Classes/Pattern.php";
include "../Classes/Comment.php";
include "../Classes/Reaction.php";
?>

<!doctype html>
<html lang="en">

<head>
    <title>Document</title>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
            <link rel="stylesheet" href="../Style/style.css">
</head>

<body class="bg-dark"> 
        <?php
        session_start();

        if(!isset($_COOKIE[$_GET['id']])){
            setcookie($_GET['id'], "unreacted");
        };

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $pattern = null;

        if ($id > 0) {
        try {
            $query = "SELECT * FROM patterns WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $pattern = $stmt->fetchObject('Pattern');
        } catch (PDOException $e) {
            echo "Ошибка: " . $e->getMessage();
        }
        }
        ?>  
        <div class="container" style="width: 1000px;">
            <div class="card-body mt-2">
                <h3 class="card-title"><p><?php echo htmlspecialchars($pattern->name); ?> от <h4><p><?php echo htmlspecialchars($pattern->author); ?></p></h4></p></h3>
                <hr>
                <div class="card-text ms-3">
                    <p><?php echo htmlspecialchars($pattern->description); ?></p>
                 </div>
            </div>
            <div class="controls">
            <form method="POST" enctype="multipart/form-data">
            <?php
                $positiveCount = 0;
                $negativeCount = 0;

                try {
                    $query = $db->prepare("
                    SELECT reaction_type, COUNT(*) as count 
                    FROM reactions 
                    WHERE reaction_type IN ('positive', 'negative') 
                    AND pattern_id = :pattern_id 
                    GROUP BY reaction_type");
                    $query->bindParam(':pattern_id', $id);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    echo "Ошибка: " . $e->getMessage();
                }

                foreach ($results as $row) {
                    if ($row['reaction_type'] === 'positive') {
                        $positiveCount = $row['count'];
                    } elseif ($row['reaction_type'] === 'negative') {
                        $negativeCount = $row['count'];
                    }
                }

                if(isset($_SESSION["user_id"])){ 
                                    $positiveCount = 0;
                $negativeCount = 0;
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['positive']) || isset($_POST['negative'])) {
                                        $positiveCount = 0;
                $negativeCount = 0;

                                        try {
                    $query = $db->prepare("
                    SELECT reaction_type, COUNT(*) as count 
                    FROM reactions 
                    WHERE reaction_type IN ('positive', 'negative') 
                    AND pattern_id = :pattern_id 
                    GROUP BY reaction_type");
                    $query->bindParam(':pattern_id', $id);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_ASSOC);
                        } catch (PDOException $e) {
                            echo "Ошибка: " . $e->getMessage();
                        }

                        foreach ($results as $row) {
                            if ($row['reaction_type'] === 'positive') {
                                $positiveCount = $row['count'];
                            } elseif ($row['reaction_type'] === 'negative') {
                                $negativeCount = $row['count'];
                            }
                        }
                        if (isset($_COOKIE[$_GET['id']])){
                        $_userId = $_SESSION["user_id"];  
                        $_pattenId = $_GET['id'];

                        switch ($_POST){
                            case isset($_POST['positive']):
                                $_type = "positive";
                                $positiveCount++;
                                $negativeCount--;
                                setcookie($_GET['id'], "positive");
                                    echo "
                                        <button class=\"btn btn-primary\" type=\"submit\" name=\"positive\">♥</button>
                                        <span>".htmlspecialchars($positiveCount)."</span>
                                        <button class=\"btn btn-danger ms-1\" type=\"submit\" name=\"negative\">X</button>
                                        <span>".htmlspecialchars($negativeCount)."</span>
                                ";
                                try{
                                    $query = "DELETE FROM reactions WHERE pattern_id = :pattern_id AND user_id = :user_id";
                                    $stmt = $db->prepare($query);
                                    $stmt->bindParam(':pattern_id', $_pattenId);
                                    $stmt->bindParam(':user_id', $_userId);
                                    $stmt->execute();
                                }
                                catch(PDOException $e){
                                        echo "<p>Ошибка, повторите попытку". $e->getMessage() ."</p>";
                                }
                $positiveCount = 0;
                $negativeCount = 0;

                                break;
                            case isset($_POST['negative']):
                                $_type = "negative";
                                setcookie($_GET['id'], "negative");
                                $positiveCount--;
                                $negativeCount++;
                                    echo "
                                        <button class=\"btn btn-success\" type=\"submit\" name=\"positive\">♥</button>
                                        <span>".htmlspecialchars($positiveCount)."</span>
                                        <button class=\"btn btn-primary ms-1\" type=\"submit\" name=\"negative\">X</button>
                                        <span>".htmlspecialchars($negativeCount)."</span>
                                ";
                                try{
                                    $query = "DELETE FROM reactions WHERE pattern_id = :pattern_id AND user_id = :user_id";
                                    $stmt = $db->prepare($query);
                                    $stmt->bindParam(':pattern_id', $_pattenId);
                                    $stmt->bindParam(':user_id', $_userId);
                                    $stmt->execute();
                                }
                                catch(PDOException $e){
                                        echo "<p>Ошибка, повторите попытку". $e->getMessage() ."</p>";
                                }

                $positiveCount = 0;
                $negativeCount = 0;

                                break;
                            }


                            $reaction = new Reaction(null, $_userId, $_pattenId, $_type);

                            try{
                            $query = "INSERT INTO reactions (user_id, pattern_id, reaction_type) VALUES (:user_id, :pattern_id, :type)";
                            $stmt = $db->prepare($query);
                            $stmt->bindParam(':user_id', $reaction->UserId);
                            $stmt->bindParam(':pattern_id', $reaction->PatternId);
                            $stmt->bindParam(':type', $reaction->Type);
                            $stmt->execute();
                            }
                            catch(PDOException $e){
                                echo "<p>Ошибка, повторите попытку". $e->getMessage() ."</p>";
                            }
                            
                        }
                    }
                    else{
                $positiveCount = 0;
                $negativeCount = 0;


                        try {


                    $query = $db->prepare("
                    SELECT reaction_type, COUNT(*) as count 
                    FROM reactions 
                    WHERE reaction_type IN ('positive', 'negative') 
                    AND pattern_id = :pattern_id 
                    GROUP BY reaction_type");
                    $query->bindParam(':pattern_id', $id);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_ASSOC);
                        } catch (PDOException $e) {
                            echo "Ошибка: " . $e->getMessage();
                        }

                        foreach ($results as $row) {
                            if ($row['reaction_type'] === 'positive') {
                                $positiveCount = $row['count'];
                            } elseif ($row['reaction_type'] === 'negative') {
                                $negativeCount = $row['count'];
                            }
                        }
                        if (isset($_COOKIE[$_GET['id']])){
                            switch ($_COOKIE[$_GET['id']]){
                            case 'positive':
                                    echo "
                                        <button class=\"btn btn-primary\" type=\"submit\" name=\"positive\">♥</button>
                                        <span>".htmlspecialchars($positiveCount)."</span>
                                        <button class=\"btn btn-danger ms-1\" type=\"submit\" name=\"negative\">X</button>
                                        <span>".htmlspecialchars($negativeCount)."</span>
                                ";
                                break;
                            case 'negative':
                                    echo "
                                        <button class=\"btn btn-success\" type=\"submit\" name=\"positive\">♥</button>
                                        <span>".htmlspecialchars($positiveCount)."</span>
                                        <button class=\"btn btn-primary ms-1\" type=\"submit\" name=\"negative\">X</button>
                                        <span>".htmlspecialchars($negativeCount)."</span>
                                ";
                                break;
                             case 'unreacted':
                                    echo "
                                        <button class=\"btn btn-success\" type=\"submit\" name=\"positive\">♥</button>
                                        <span>".htmlspecialchars($positiveCount)."</span>
                                        <button class=\"btn btn-danger ms-1\" type=\"submit\" name=\"negative\">X</button>
                                        <span>".htmlspecialchars($negativeCount)."</span>
                                ";
                                break;
                            }
                        }
                        else{
                            echo "
                                <button class=\"btn btn-success\" type=\"submit\" name=\"positive\">♥</button>
                                <span>".htmlspecialchars($positiveCount)."</span>
                                <button class=\"btn btn-danger ms-1\" type=\"submit\" name=\"negative\">X</button>
                                <span>".htmlspecialchars($negativeCount)."</span>
                            ";
                        }
                    }
                                    $positiveCount = 0;
                $negativeCount = 0;
                }
                    ?>
            </form>
            <a class="btn btn-primary" href="../index.php">На главный экран</a>
            <a class="btn btn-secondary" href="../Views/view.php">К паттернам</a>
            </div>
        </div>
        <hr>

            <?php

                if(isset($_SESSION["user_id"]))
                { 
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
                        $_author = $_SESSION["user_name"]; 
                        $_userId = $_SESSION["user_id"];  
                        $_pattenId = $_GET['id']; 
                        $_content = $_POST['content'];

                        $comment = new Comment(null, $_author, $_userId, $_pattenId, $_content);

                        try{
                            $query = "INSERT INTO comments (author, user_id, pattern_id, content) VALUES (:author, :user_id, :pattern_id, :content)";
                            $stmt = $db->prepare($query);
                            $stmt->bindParam(':author', $comment->Author);
                            $stmt->bindParam(':user_id', $comment->UserId);
                            $stmt->bindParam(':pattern_id', $comment->PatternId);
                            $stmt->bindParam(':content', $comment->Content);
                            $stmt->execute();
                        }
                        catch(PDOException $e){
                            echo "<p>Ошибка, повторите попытку". $e->getMessage() ."</p>";
                        }
                    }

                                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

            try {
            $query = "DELETE FROM comments WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_POST['delete'], PDO::PARAM_INT);
            $stmt->execute();
            $comments = $stmt->fetchAll(PDO::FETCH_CLASS, 'Comment');
            } catch (PDOException $e) {
                echo "Ошибка: " . $e->getMessage();
            }

            }

                    echo "        
                        <div class=\"container\" style=\"width: 1000px;\">
                        <form class=\"d-flex flex-column  align-items-start h-100 rounded-3\" method=\"POST\" enctype=\"multipart/form-data\">
                        <div>
                        <form method=\"POST\" enctype=\"multipart/form-data\">
                        <textarea class=\"item flex-row w-40 rounded-3 p-1 mt-1\" style=\"width: 950px; height: 100px; resize: none;\" placeholder=\"Ваш комментарий . . . \" name=\"content\"></textarea>
                        </div>
                        <div class=\"controls\">
                        <button class=\"btn btn-primary\" name=\"add_comment\" type=\"submit\">Опубликовать</button>
                        </form>
                        </div>
                        </form>                            
                        </div>";
                }
                else{
                    echo "        
                    <div class=\"container\" style=\"width: 1000px;\">
                    <div class=\"controls\">
                    <a class=\"btn btn-danger\" href=\"../Views/auth.php\">Войти</a>
                    </div>
                    </div>";
                }
            ?>  
        <hr>
        <div class="container" style="width: 1000px;">
            <?php    
            $comments = [];
            $_pattenId = $_GET['id'];

            try {
            $query = "SELECT * FROM comments WHERE pattern_id = :id ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $comments = $stmt->fetchAll(PDO::FETCH_CLASS, 'Comment');
            } catch (PDOException $e) {
                echo "Ошибка: " . $e->getMessage();
            }

            if(empty($comments)){
                echo "
                    <span>Нет комментариев</span>
                ";
            }

            foreach ($comments as $comment):

                if(isset($_SESSION['user_id'])){



                if($comment->user_id == $_SESSION['user_id'] || isset($_SESSION['admin'])){
                    ?>
                    <div class="mb-2">
                            <div class="item d-flex align-items-start">
                                <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="delete" value=<?php echo htmlspecialchars($comment->id); ?>>
                                <button class="btn item btn-danger" type="submit">X</button>
                                </form>
                                <span class="ms-1 item w-450"><h5><?php echo htmlspecialchars($comment->author); ?>:</h5></span>
                            </div>
                                        <p class="item flex-row"><?php echo htmlspecialchars($comment->content); ?></p>
                    </div>
                    <?php
            }                
        }
            else{

             ?>
            <div class="mb-2 d-flex flex-column">
            <span class="item flex-row w-450" style="width: 450px;"><h5><?php echo htmlspecialchars($comment->author); ?>:</h5></span>
            <p class="item flex-row"><?php echo htmlspecialchars($comment->content); ?></p>
            </div>
            <?php 
            }
        endforeach;       
        ?>
        </div>
    
    <script src="../Sequencer/Script/script.js"></script>   
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>
</html>
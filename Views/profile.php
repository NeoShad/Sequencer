<?php
include "../DB/DBConn.php" ;
include "../Classes/user.php";
include "../Classes/pattern.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Style/style.css">
</head>
<body class="bg-dark">
    <div class="container" style="width: 1000px;">
        <div class="controls">
            <div class="d-flex flex-column flex-md-row gap-5 me-4">
                <?php
                                session_start();

if (!isset($_SESSION["user_id"])) {
    header('HTTP/1.0 403 Forbidden');
    die('<p>Доступ запрещен</p>');
}

                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tags']) || isset($_POST['description'])){
                    $_tags = $_POST['tags'];
                    $_desc = $_POST['description'];

                    try {
                        $query = "UPDATE users SET description = :desc, tags = :tags WHERE id = :id";
                        $stmt = $db->prepare($query);
                        $stmt->bindParam(':desc', $_desc);
                        $stmt->bindParam(':tags', $_tags);
                        $stmt->bindParam(':id', $_SESSION['user_id']);
                        $stmt->execute();  
                    } catch (PDOException $e) {
                    echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
                    }
                }

                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['logout'])){
                    if (isset($_SERVER['HTTP_COOKIE'])) {
                        $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
                        foreach($cookies as $cookie) {
                            $parts = explode('=', $cookie);
                            $name = trim($parts[0]);
                            setcookie($name, '', time()-1000);
                            setcookie($name, '', time()-1000, '/');
                        }
                    }
                    session_abort();
                    header("Location: ../index.php");
                    exit();                   
                }

                $id = $_SESSION["user_id"];
                $user = null;
        
                try {
                    $query = "SELECT * FROM users WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $user = $stmt->fetchObject('User');
                } catch (PDOException $e) {
                    echo "Ошибка: " . $e->getMessage();
                }
                ?>
                <div class="flex-shrink-0">
                    <div class="image-container" style="width: 250px; height: 250px;">
                        <img src="<?php 
                        if($user->avatar_path != null){
                            echo $user->avatar_path;
                            }
                            else{
                                echo "../Resources/placeholder.png";
                            }
                            
                            ?>" class="img-fluid rounded" alt="Картинка">
                    </div>
                </div>
                <div class="d-flex flex-column flex-grow-1" style="width: 500px;">
                    <div class="pb-3 mb-3">
                        <span><h2><?php echo $user->name;?></h2></span>
                    </div>
                    <div class="border-bottom pb-3 mb-3">
                        <p class="mb-0"><?php if(isset($user->tags)){
                            echo htmlspecialchars($user->tags);
                        }
                        else{
                                                    echo "No information";
                        } 
?></p>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-2">
                            <?php if(isset($user->description)){
                            echo htmlspecialchars($user->description);
                        }
                        else{
                                                    echo "No information";
                        } ;?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="controls">
                    <a class="btn btn-primary" href="../index.php">На главный экран</a>
                    <form method="POST" enctype="multipart/form-data">
                        <button name="logout" class="btn btn-danger" type="submit">Выйти</button>
                    </form>
                    <a class="btn btn-success" href="../Views/creator.php">Создать</a>
                    <button type="button" data-bs-toggle="collapse" data-bs-target="#changeInfo" class="btn btn-primary">Изменить профиль</button>
                    <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#userPat">Ваши паттерны</button>
                    <?php
                        if($user->admin){
                        echo "<a class=\"btn btn-info ms-2\" href=\"../Views/panel.php\">Админ панель</a>";
                        }
                        ?>
            </div>
        </div>
    </div>
        <div class="container" style="width: 1000px;">        
            <div class="controls">
                <div class="collapse" id = "changeInfo">
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <div>
                <input class="item flex-row rounded-3 p-1" style="width: 500px;" placeholder="tags" name="tags">
                <div class="flex-column">
                    <textarea class="item flex-row mt-2 rounded-3 p-1" style="width: 500px; height: 350px;"  name="description" placeholder="desc"></textarea>
                </div>
            </div>
        <div class="controls">
        <button class="btn btn-primary" type="submit">Изменить</button>
        </form>
                </div>
                <div class="collapse" id = "userPat">
                    <div class="d-flex flex-wrap justify-content-center">  
                        <?php 
                        $userPatterns = [];


                            try {
                            $query = "SELECT * FROM patterns WHERE author = :author ORDER BY id DESC";
                            $stmt = $db->prepare($query);
                            $stmt->bindParam(':author', $_SESSION["user_name"]);
                            $stmt->execute();
                            $userPatterns = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');
                            } catch (PDOException $e) {
                                echo "Ошибка: " . $e->getMessage();
                            }
                        foreach ($userPatterns as $pattern): ?>
                        <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>">
                            <div class="card bg-secondary m-2" id="card" style="width: 300px; height: 400px;">
                                <div class="card-body" id="card-body">
                                    <h5 class="card-title text-light"><?php echo htmlspecialchars($pattern->name); ?></h5>
                                    <a class="btn btn-primary ms" href="../Views/details.php?id=<?php echo htmlspecialchars($pattern->id); ?>">Подробнее</a>
                                    <hr>
                                    <div class="card-text w-100 h-50">
                                        <p class=""><?php echo htmlspecialchars($pattern->description); ?></p>
                                    </div>
                                    <hr>
                                    <p class="card-subtitle text-light mb-2 mt-2"><?php echo htmlspecialchars($pattern->author); ?></p>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
       
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
<?php
include "../DB/DBConn.php" ;
include "../Classes/Pattern.php";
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

        $patterns = [];
        $userPatterns = [];
        $default = [];

        if(isset($_SESSION["user_name"])){
            try {
            $query = "SELECT * FROM patterns WHERE author = :author ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':author', $_SESSION["user_name"]);
            $stmt->execute();
            $userPatterns = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');
        } catch (PDOException $e) {
            echo "Ошибка: " . $e->getMessage();
        }
        }

        try {
            $query = "SELECT * FROM patterns ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $patterns = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');
        } catch (PDOException $e) {
            echo "Ошибка: " . $e->getMessage();
        }

        try {
            $query = "SELECT * FROM default_patterns ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $default = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');
        } catch (PDOException $e) {
            echo "Ошибка: " . $e->getMessage();
        }

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
            try {
            $query = "DELETE FROM patterns WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_POST['delete'], PDO::PARAM_INT);
            $stmt->execute();

            $query = "SELECT * FROM patterns ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $patterns = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');

            $query = "SELECT * FROM patterns WHERE author = :author ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':author', $_SESSION["user_name"]);
            $stmt->execute();
            $userPatterns = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');


            } catch (PDOException $e) {
                echo "Ошибка: " . $e->getMessage();
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DEFdelete'])) {
            try {
            $query = "DELETE FROM default_patterns WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_POST['DEFdelete'], PDO::PARAM_INT);
            $stmt->execute();

            $query = "SELECT * FROM default_patterns ORDER BY id DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $default = $stmt->fetchAll(PDO::FETCH_CLASS, 'Pattern');

            } catch (PDOException $e) {
                echo "Ошибка: " . $e->getMessage();
            }
        }

        ?>
        <div class="container">        
            <div class="controls">
            <a class="btn btn-primary" href="../index.php">На главный экран</a>
            <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#allPat">
            Все паттерны
            </button>
            <?php if(isset($_SESSION["user_id"])){
                echo "<button class=\"btn btn-secondary\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#userPat\">Ваши паттерны</button>";
                }
                ?>
            </div>
             <div class="collapse" id = "allPat">
            <div class="d-flex flex-wrap justify-content-center">  
                <?php foreach ($patterns as $pattern): 
                if(isset($_SESSION['$user_id'])){
                    if($pattern->user_id == $_SESSION['user_id'] || isset($_SESSION['admin'])){?>
                <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>">
                    <div class="card bg-secondary m-2" id="card" href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>" style="width: 300px; height: 400px;"> 
                                                        <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="delete" value=<?php echo htmlspecialchars($pattern->id); ?>>
                                <button class="btn item btn-danger ms-1 mt-1" type="submit">X</button>
                                </form>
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
                                <?php }}else{?>
                                               <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>">
                    <div class="card bg-secondary m-2" id="card" href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>" style="width: 300px; height: 400px;"> 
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
                <?php 
            }endforeach; ?>
            </div>
        </div>
                
        <div class="collapse" id = "userPat">
            <div class="d-flex flex-wrap justify-content-center">  
                <?php foreach ($userPatterns as $pattern): 
                                                        if($pattern->user_id == $_SESSION['user_id'] || isset($_SESSION['admin'])){
                    ?>

                    <div class="card bg-secondary m-2" id="card" style="width: 300px; height: 400px;">
                                        <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>">
                <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="delete" value=<?php echo htmlspecialchars($pattern->id); ?>>
                <button class="btn item btn-danger ms-1 mt-1" type="submit">X</button>
                </form>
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
                <?php }else{?>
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
                <?php }endforeach; ?>
            </div>
        </div>
        <hr></hr>

        <div>
            <div class="d-flex flex-wrap justify-content-center">  
                <?php foreach ($default as $pattern): 
                                    if(isset($_SESSION['admin'])){
                    ?>
                <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>&def=true">
                    <div class="card bg-secondary m-2" id="card" href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>" style="width: 300px; height: 400px;"> 
                                <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="DEFdelete" value=<?php echo htmlspecialchars($pattern->id); ?>>
                                <button class="btn item btn-danger ms-1 mt-1" type="submit">X</button>
                                </form>
                        <div class="card-body" id="card-body">
                            <h5 class="card-title text-light"><?php echo htmlspecialchars($pattern->name); ?></h5>
                            <hr>
                            <div class="card-text w-100 h-50">
                                <p><?php echo htmlspecialchars($pattern->description); ?></p>
                            </div>
                        </div>
                </div>
                </a>
                    <?php
                }
                else{
                    
                    
                    ?>
                <a href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>&def=true">
                    <div class="card bg-secondary m-2" id="card" href="../index.php?id=<?php echo htmlspecialchars($pattern->id); ?>" style="width: 300px; height: 400px;"> 
                        <div class="card-body" id="card-body">
                            <h5 class="card-title text-light"><?php echo htmlspecialchars($pattern->name); ?></h5>
                            <hr>
                            <div class="card-text w-100 h-50">
                                <p><?php echo htmlspecialchars($pattern->description); ?></p>
                            </div>
                        </div>
                </div>
                </a>
                <?php } endforeach; ?>
            </div>
        </div>
       

    <script src="..//Script/script.js"></script>   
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
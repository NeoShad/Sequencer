<?php
include "../Sequencer/DB/DBConn.php";
include "../Sequencer/Classes/pattern.php";
include "../Sequencer/Classes/user.php";
include "../Sequencer/Classes/reaction.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Sequencer/Style/style.css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>
<body class="bg-dark">
            <div class="container">
                <div class="sequencer-container">
                    <div class="keyboard" id="keyboard"></div>
                    <div class="sequencer" id="sequencer"></div>
                </div>
        
                <div class="controls">
                    <button id="playButton" class="btn btn-primary">Воспроизвести</button>
                    <button id="stopButton" class="btn btn-primary">Остановить</button>
                    <button id="clearButton" class="btn btn-primary">Очистить</button>
                    <div class="bpm-control">
                        <span>Скорость:</span>
                        <input type="range" id="bpmSlider" min="40" max="200" value="120">
                        <span id="bpmValue">120</span>
                    </div>
                    <button id="exportButton" class="btn btn-secondary">Экспорт</button>
                    <button id="importButton" class="btn btn-secondary">Импорт</button>
                    <input type="file" id="importFile" accept=".json" style="display: none;">
            <?php
            session_start();


            if (isset($_GET['id'])) {
                if (isset($_GET['def'])) {
                $id = $_GET['id'];

                try {
                    $query = "SELECT pattern_data FROM default_patterns WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $patternData = $stmt->fetch(PDO::FETCH_ASSOC);
                    $data = implode($patternData);

                    echo "<p hidden id=\"PatData\">" . htmlspecialchars($data) ."</p>";
                } catch (PDOException $e) {
                    echo "Ошибка загрузки паттерна: " . $e->getMessage();
                }
            }
                else{
                    $id = $_GET['id'];

                try {
                    $query = "SELECT pattern_data FROM patterns WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $patternData = $stmt->fetch(PDO::FETCH_ASSOC);
                    $data = implode($patternData);

                    echo "<p hidden id=\"PatData\">" . htmlspecialchars($data) ."</p>";
                } catch (PDOException $e) {
                    echo "Ошибка загрузки паттерна: " . $e->getMessage();
                }
                }
            }
            

            if(isset($_SESSION["user_name"]) && !isset($_COOKIE['isReg'])){
                $user = new User(null, $_SESSION["user_name"]);
                $reactions = [];

                try{
                $query = "SELECT id, password FROM users WHERE name = :name";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':name', $user->Name);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $id = $result['id'];
                }
                catch(PDOException $e){
                    echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
                }

                $_SESSION["user_id"] = $id;

                try{
                $query = "SELECT * FROM reactions WHERE user_id = :user_id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $id);
                $stmt->execute();
                $reactions = $stmt->fetchAll(PDO::FETCH_CLASS, 'Reaction');
                }
                catch(PDOException $e){
                    echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
                }

                    foreach($reactions as $reaction){
                        setcookie($reaction->pattern_id, $reaction->reaction_type);
                }

                setcookie('isReg', 'true');
            }

            if(isset($_SESSION["user_name"])){

                echo "<a class=\"btn btn-success\" href=\"../Sequencer/Views/profile.php?id=". $_SESSION["user_id"] ."\">Профиль</a>";
            } 
            else{
                echo "<a class=\"btn btn-danger\" href=\"../Sequencer/Views/auth.php\">Войти</a>";
            }
            ?>
            <a class="btn btn-info" href="../Sequencer/Views/view.php">Паттерны пользователей</a>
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
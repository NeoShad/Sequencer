<?php
include "../DB/DBConn.php";
include "../DB/backup.php";
include "../Classes/pattern.php";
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
      <?php  
        session_start();
if (!isset($_SESSION['admin']) || !(bool)$_SESSION['admin']) {
    header('HTTP/1.0 403 Forbidden');
    die('<p>Доступ запрещен</p>');
}

$backup = new DatabaseBackup();
$message = '';

if ($_POST['action'] ?? '' === 'create_backup') {
    $result = $backup->createBackup();
    $message = $result['success'] ? 'Резервная копия создана успешно!' : 'Ошибка: ' . $result['error'];
} elseif ($_POST['action'] ?? '' === 'restore_backup' && $_POST['filename'] ?? '') {
    $result = $backup->restoreBackup($_POST['filename']);
    $message = $result['success'] ? 'База данных восстановлена!' : 'Ошибка: ' . $result['error'];
} elseif ($_POST['action'] ?? '' === 'download_backup' && $_POST['filename'] ?? '') {
    $filepath = $backup->getBackupDir() . $_POST['filename'];
    if (file_exists($filepath)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $_POST['filename'] . '"');
        readfile($filepath);
        exit;
    }
}

$backups = $backup->getBackupList();
    ?>

    <div class="container"  style="width: 2000px;">            
        <span><h3>Создание стандартного паттерна</h3></span>
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <div>
                <input class="item flex-row rounded-3 p-1 mt-1 ms-3" style="width: 320px;" placeholder="name" name="name">
                <input class="item flex-row rounded-3 p-1 mt-1 ms-3" style="width: 460px;" name="description" placeholder="desc"></textarea>
                <input class="item flex-row text-light rounded-3 p-1 mt-1 ms-3" type="file" id="pattern_file" name="pattern_file" accept=".json">
                <button name="defpat" class="btn item flex-row btn-primary ms-3" type="submit">Создать</button>
            </div>
        <div class="controls">
        </form>
        </div>
    </div>
    <hr></hr>
        <div class="container"  style="width: 2000px;">
                        <span><h3>Создание админа</h3></span>
        <form class="d-flex flex-column justify-content-center align-items-center h-100 rounded-3" method="POST" enctype="multipart/form-data">
            <div>
              <input class="item flex-row rounded-3 p-1 mt-1 ms-3" style="width: 350px;" placeholder="name" name="name">
              <input class="item flex-row w-40 rounded-3 p-1 mt-1 ms-2" style="width: 210px;" placeholder="password" type="password" name="password">
              <input class="item flex-row w-40 rounded-3 p-1 mt-1 ms-2" style="width: 210px;" placeholder="confirm password" type="password" name="corPassword">
              <input class="item flex-row text-light rounded-3 p-1 mt-1 ms-3" type="file" name="avatar" accept="image/*">
              <button class="btn item flex-row btn-primary ms-2" type="submit">Создать</button>
            </div>
        <div class="controls">
        </form>
        </div>
    </div>
    <hr></hr>
    <div class="container" style="width: 2000px;">
            <div>
        <span><h3>Управление резервными копиями</h3></span>
        
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card bg-dark">
                    <div class="card-header">
                        <p class="mb-0">Создать резервную копию</p>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="create_backup">
                            <button type="submit" class="btn btn-primary">Создать бэкап</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card bg-dark">
                    <div class="card-header">
                        <span><h5 class="mb-0">Информация</h5></span>
                    </div>
                    <div class="card-body">
                        <p><strong>Всего бэкапов:</strong> <?= count($backups) ?></p>
                        <p><strong>Последний бэкап:</strong> 
                            <?= $backups[0]['created'] ?? 'Нет бэкапов' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Список резервных копий</h5>
            </div>
            <div class="card-body">
                <?php if (empty($backups)): ?>
                    <p class="text-muted">Нет резервных копий</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Имя файла</th>
                                    <th>Размер</th>
                                    <th>Дата создания</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $backup): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($backup['filename']) ?></td>
                                        <td><?= round($backup['size'] / 1024 / 1024, 2) ?> MB</td>
                                        <td><?= $backup['created'] ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="download_backup">
                                                <input type="hidden" name="filename" value="<?= $backup['filename'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success">Скачать</button>
                                            </form>
                                            
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Восстановить базу данных из этого бэкапа?')">
                                                <input type="hidden" name="action" value="restore_backup">
                                                <input type="hidden" name="filename" value="<?= $backup['filename'] ?>">
                                                <button type="submit" class="btn btn-sm btn-warning">Восстановить</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="controls">
            <a class="btn btn-primary" href="../index.php">На главный экран</a>
        </div>
    </div>

    <?php

     if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['name']) and isset($_POST['password']) and $_POST['password'] == $_POST['corPassword']) {
        $_name = $_POST['name'];
        $_password = $_POST['password'];

 $avatarPath = null;

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../Sequencer/Resources/';
            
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

        $user = new User(null, $_name, password_hash($_password, PASSWORD_DEFAULT), null, null, $avatarPath, true);

        try {
        $query = "SELECT id FROM users WHERE name = :name";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $user->Name);
        $stmt->execute();  
        
        if ($stmt->fetch()) {
        echo "<p class='text-danger'>Админ уже существует</p>";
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
            echo "<p class='text-center'>Админ добавлен</p>";
            }
        }
    } catch (PDOException $e) {
        echo "<p class='text-danger'>Ошибка, повторите попытку ". $e->getMessage() ."</p>";
    }
}

      if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['defpat'])) {

        $_name = $_POST['name'];
        $_author = $_SESSION["user_name"];
        $_userid = $_SESSION["user_id"];  
        $json_data = $_FILES['pattern_file'] ?? null;
        $_description = $_POST['description'];

        $patternJson = file_get_contents($json_data['tmp_name']);

        $pattern = new Pattern(null, $_name, $_author, $_userid, $patternJson, $_description);

        try{
            $query = "INSERT INTO default_patterns (name, pattern_data, description) VALUES (:name, :pattern_data::jsonb, :description)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $pattern->Name);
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
    <script src="../Script/script.js"></script>
</body>
</html>
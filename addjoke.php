<?php
if (isset($_POST['joketext'])) {
    try {
        include 'includes/DatabaseConnection.php';

        $imageName = null;

        if (isset($_FILES['jokepic']) && $_FILES['jokepic']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/jokepic/';
            $imageName = time() . '_' . basename($_FILES['jokepic']['name']);
            $targetPath = $uploadDir . $imageName;
            move_uploaded_file($_FILES['jokepic']['tmp_name'], $targetPath);
        }

        $sql = 'INSERT INTO joke (joketext, jokedate, jokepic) 
                VALUES (:joketext, CURDATE(), :jokepic)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':jokepic', $imageName);
        $stmt->execute();

        header('Location: jokes.php');
        exit;
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';
?>

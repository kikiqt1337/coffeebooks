<?php

require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name =  htmlspecialchars(trim($_POST['name__book']));
    $author =  htmlspecialchars( trim($_POST['author__book']));
    $year = $_POST['year__book'];

    $errors = [];

    if (empty($name)) {
       $errors['name'] = 'Название пустое';
    }
    if (empty($author)) {
       $errors['name'] = 'Автор не прописан';
    }
    if ($year > 2026) {
      $errors['year'] = 'Такой год еще не наступил';
    }
     if(count($errors) > 0){
        session_start();
        $_SESSION['errors'] = $errors;
        header("Location: ../../index.php");
        exit;
    }
    $stmt = $pdo->prepare('SELECT id FROM books WHERE title = ?');
    $stmt->execute([$name]);
    if ($stmt->fetch()) {
     session_start();
     $_SESSION['errors']['name'] ='Такая книга уже есть в каталоге';
     header("Location: ../../index.php");
     exit;
    }
    try {
      $stmt = $pdo ->prepare('INSERT INTO books(title , author , year) VALUES (? , ? , ?)');
      $stmt->execute([$name , $author , $year]);
      header('Location: ../../index.php');
    } catch (PDOException $ex) {
      session_start();
      $_SESSION['errors']['name'] = $ex->getMessage();
      header("Location: ../../index.php");
      exit;
    }
    
}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzeo</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style/style.css?v=<?php echo filemtime(PROJECT_ROOT.'/style/style.css'); ?>">
</head>

<body>
    <nav>
        <a href="<?php echo BASE_URL; ?>/index.php" class="logo">
            <img src="<?php echo BASE_URL; ?>/image/Logoquizzo.png" alt="Logo Quizzeo">
        </a>
        <a href="<?php echo BASE_URL; ?>/index.php">Quizzo</a>
        <a href="<?php echo BASE_URL; ?>/create_quiz.php">Créer mon Quizzo</a>
        <a href="<?php echo BASE_URL; ?>/classement.php">Classement</a>
    </nav> 
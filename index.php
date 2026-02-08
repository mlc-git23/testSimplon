<?php
    require_once('./connexion.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $enregistrer = $_POST['btn1'];

        header('Location: EnregistrerBuzz.php');

        
    }

    $sql = 'SELECT id_buzz, titre_buzz, describ, image_buzz FROM buzznumerique ORDER BY id_buzz DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $buzzList = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav><a href="APropos.php">A propos</a></nav>
    </header>
    <div class="container">

        <h2>Bienvenue sur notre espace buzz Numerique</h2>
        <div class="espaceBuzz">

            
            

                <?php foreach($buzzList as $buzz): ?>
                
                    <h2 class="titreb"><?= htmlspecialchars($buzz['titre_buzz']) ?></h2>
                    <li class="description"><?= htmlspecialchars($buzz['describ']) ?></li>
                    
                        <?php if(!empty($buzz['image_buzz'])): ?>
                        <img src="uploads/<?= htmlspecialchars($buzz['image_buzz']) ?>" alt="Image du buzz" width=200>
                        <?php endif; ?>
                    
                
            

            <hr>
            <?php endforeach; ?>
        </div>
    
        <form method="POST">
            <input type="submit" name="btn1" value="Enregistrer Buzz">
        </form>
    </div>
</body>
</html>
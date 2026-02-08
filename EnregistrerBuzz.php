<?php
 require_once('./connexion.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $titre = $_POST['titre'];
        $text = $_POST['texte'];
        
        if(isset($_FILES['files']) && $_FILES['files']['error'] == 0){

            $nomImage = basename($_FILES['files']['name']);
            $targetDir = "uploads/";
            $targetFile = $targetDir . $nomImage;
            
            $fileType = mime_content_type($_FILES['files']['tmp_name']);

            if(strpos($fileType, 'image') !== false){

                if(move_uploaded_file($_FILES['files']['tmp_name'], $targetFile)){

                    $sql = 'INSERT INTO buzznumerique (titre_buzz, describ, image_buzz) VALUES (:titre, :texte, :image)';

                    $stmt = $pdo->prepare($sql);

                    $stmt->bindParam(':titre', $titre);
                    $stmt->bindParam(':texte', $text);
                    $stmt->bindParam(':image', $nomImage);
                    $stmt->execute();

                    header('Location: index.php');

                    exit;
                } else {

                    echo 'Erreur lors du téléchargement du fichier';

                }
            } else {

                echo "Le fichier doit être image"; 
            }
        } else {    
                
            echo "Aucun fichier Valide n'à été uploadé"; 
        }
    }
        
        
    $pdo = null;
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
    <form class="form" method="POST" enctype="multipart/form-data">

        <p> Publiez un buzz</p>

        <label for="titre">Titre:</label>
        <input type="text" name="titre" id="titre">
        
        <label for="texte">Description:</label>
        <textarea name="texte" id="texte" maxlength="250"></textarea>


        <input type="file" name="files" id="files" >

        <input type="submit" name="btn2" value="Enregistrer">
    </form>
</body>
</html>
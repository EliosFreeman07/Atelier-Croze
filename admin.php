<?php
$pdo = new PDO('mysql:host=localhost;dbname=site_galerie', 'root', '');

// AJOUT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $destination = "images/" . $imageName;

    move_uploaded_file($tmpName, $destination);

    $stmt = $pdo->prepare("INSERT INTO galerie (url_image, titre, description, prix) VALUES (?, ?, ?, ?)");
    $stmt->execute([$destination, $titre, $description, $prix]);
}

// SUPPRESSION
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // récupérer image
    $stmt = $pdo->prepare("SELECT url_image FROM galerie WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch();

    unlink($image['url_image']); // supprime fichier

    $stmt = $pdo->prepare("DELETE FROM galerie WHERE id = ?");
    $stmt->execute([$id]);
}

// RÉCUPÉRATION DES PHOTOS
$stmt = $pdo->query("SELECT * FROM galerie");
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
</head>
<body>
<h2>Ajouter une photo</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required><br><br>
    <input type="text" name="titre" placeholder="Titre" required><br><br>
    <textarea name="description" placeholder="Description" required></textarea><br><br>
    <input type="text" name="prix" placeholder="Prix" required><br><br>
    <button type="submit">Ajouter</button>
</form>

<hr>

<h2>Photos existantes</h2>

<?php foreach ($photos as $photo): ?>
    <div style="margin-bottom:20px;">
        <img src="<?= $photo['url_image'] ?>" width="150"><br>
        <strong><?= $photo['titre'] ?></strong><br>
        <?= $photo['description'] ?><br>
        <?= $photo['prix'] ?><br>
        <a href="?delete=<?= $photo['id'] ?>">Supprimer</a>
    </div>
<?php endforeach; ?>
</body>
</html>



<!-- => ce qui reste à faire :
1) créer la base + table (??)
2) tester l'ajout de photos et vérifier l'affichage dans la site galerie
3) être guidé pour sécuriser l’admin avec mot de passe, étape par étape

NB : le propriétaire du site fait ajouter/supprimer sur http://localhost/ton-projet/admin.php (les infos sont stockées dans MySQL => à voir) -->
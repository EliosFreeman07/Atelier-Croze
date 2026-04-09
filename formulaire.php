<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// --- Configuration MySQL ---
$host = "localhost";
$dbname = "sitePhilippe";       // nom de ta base
$user = "root";         // utilisateur MySQL
$pass = "";             // mot de passe MySQL (vide par défaut sur XAMPP)

// --- Configuration Email ---
$emailDestinataire = "oiseaudefeu07@gmail.com";  // ton adresse mail
$motDePasseApp = "fyjpuxmqrcilzegr"; // mot de passe d'application Gmail

// --- Validation du formulaire ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Accès interdit");
}

$nom = trim($_POST["nom"]);
$email = trim($_POST["email"]);
$message = trim($_POST["message"]);

if (empty($nom) || empty($email) || empty($message)) {
    die("Tous les champs sont obligatoires.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email invalide.");
}

// Échapper caractères spéciaux pour la base
$nomSQL = htmlspecialchars($nom);
$emailSQL = htmlspecialchars($email);
$messageSQL = htmlspecialchars($message);

// --- Enregistrement en base MySQL ---
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion MySQL: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nomSQL, $emailSQL, $messageSQL);
$stmt->execute();
$stmt->close();
$conn->close();

// --- Envoi Email via PHPMailer ---
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $emailDestinataire;
    $mail->Password = $motDePasseApp;
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom($emailDestinataire, 'Formulaire site');
    $mail->addAddress($emailDestinataire); // réception du mail
    $mail->addReplyTo($email, $nom);       // si tu réponds, ça va au client

    $mail->Subject = "Nouveau message depuis le formulaire";
    $mail->Body = "Nom : $nom\nEmail : $email\n\nMessage :\n$message";

    $mail->send();
} catch (Exception $e) {
    error_log("Erreur envoi mail: {$mail->ErrorInfo}");
}

// --- Redirection vers page de remerciement ---
header("Location: merci.html");
exit;


// http://localhost/Philippe/formulaire.php
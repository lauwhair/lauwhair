<?php
if ($_SERVER["REQUEST_METHOD"]=="POST") {
  $nom = htmlspecialchars($_POST['nom']);
  $telephone = htmlspecialchars($_POST[telephone']);
  $email = htmlspecialchars($POST['email']);
  $date = htmlspecialchars($POST['date']);
  $heure = htmlspecialchars($POST['heure']);
  $prestation= htmlspecialchars($POST['prestation']);

  $destinataire = "lauwhaircoiffure@gmail.com";
  $sujet = "Nouvelle réservation Lauw Hair";

  $message = "
  Nouvelle demande de rendez-vous : 

  Nom : $nom
  Téléphone : $telephone
  Email : $email

  Date : $date
  Heure : $heure
  Prestation : $prestation
  ";

  $headers = From: noreply@lauwhair.fr\r\n";
  $headers .= :Reply-To: $email\r\n";

  if (mail($destinataire, $sujet, $message, $headers)) {
      echo"Rendez-vous enregistré avec succès.";
   } else {
          echo"Erreur lors de l'envoi."
    }     
  }
  ?>
  

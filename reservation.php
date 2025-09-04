<?php
    // Vérifier si le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Valider et nettoyer les données du formulaire
        $nom = htmlspecialchars(strip_tags(trim($_POST["nom"])));
        $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $objet = htmlspecialchars(strip_tags(trim($_POST["objet"])));
        $phone = htmlspecialchars(strip_tags(trim($_POST["phone"])));
        $message = htmlspecialchars(strip_tags(trim($_POST["message"])));
        $typeReservation = htmlspecialchars(strip_tags(trim($_POST["typeReservation"])));
        $montantReservation = filter_var($_POST["montantReservation"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $erreur = '';

        // Vérifier si l'email est valide
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Format d\'email invalide.';
        } 
        // Vérifier si le numéro de téléphone contient uniquement des chiffres
        else if (!preg_match('/^[0-9]+$/', str_replace('+243', '', $phone))) {
            $erreur = 'Le numéro de téléphone doit contenir uniquement des chiffres.';
        } 
        // Vérifier si le nom contient uniquement des lettres et des espaces
        else if (!preg_match('/^[a-zA-Z\s]+$/', $nom)) {
            $erreur = 'Le nom ne peut contenir que des lettres et des espaces.';
        } 
        // Vérifier si le message ne dépasse pas 500 caractères
        else if (strlen($message) > 500) {
            $erreur = 'Le message ne peut pas dépasser 500 caractères.';
        }
        // Valider le type de réservation
        else if (empty($typeReservation)) {
            $erreur = 'Le type de réservation est obligatoire.';
        }
        // Valider le montant de la réservation
        else if (!is_numeric($montantReservation)) {
            $erreur = 'Le montant de la réservation doit être un nombre.';
        }
        // Si toutes les validations passent, préparer le message WhatsApp
        else {
            // Calculer le total (exemple : ajouter une taxe de 10%)
            $total = $montantReservation * 1.10;

            // Préparer le message WhatsApp (similaire à votre code JavaScript)
            $whatsappurl = "https://wa.me/243985138001?text=" .
                urlencode("Nom du client: " . $nom . "\n" .
                    "Email: " . $email . "\n" .
                    "Objet: " . $objet . "\n" .
                    "Numéro de téléphone: " . $phone . "\n" .
                    "Type de réservation: " . $typeReservation . "\n" .
                    "Montant de la réservation: " . $montantReservation . "\n" .
                    "Total: " . $total . "\n" .
                    "Message: " . $message);

            // Rediriger vers WhatsApp
            echo "<script>window.location.href = '" . $whatsappurl . "';</script>";
            exit();
        }
    }
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/bootstrap.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Reservez dés maintenant</title>
</head>

<body>


    <?php
    include('header.php');
    ?>
    <main>

        <div class="container" style=" height: 200px;
  background: rgba(255,255,255,0.6);
  background-blend-mode: normal;">
            <div class="row d-flex align-items-center justify-content-center text-center p-4" data-aos="zoom-in-down" data-aos-duration="1000">

                <div class="col-lg-4 col-md-4 col-sm-12 d-flex align-items-center justify-content-center text-center p-4">
                    <img src="images/jeremie.JPG" alt="image" class="rounded-circle m-2 ronna" style="width: 150px; height:150px; ">
                    <img src="images/lenoir (2).jpg" alt="image" class="rounded-circle ronna" style="width: 200px; height:200px;">
                    <img src="images/mika.jpg" alt="image" class="rounded-circle m-2 ronna" style="width: 150px; height:150px;">
                </div>
            </div>

        </div>

        <div class="container p-5" >

            <section class="get-in-touch">
                <h1 class="title">Reservation</h1>
                <?php if (!empty($erreur)): ?>
                    <div class="alert alert-danger"><?php echo $erreur; ?></div>
                <?php endif; ?>
                <form class="contact-form row" method="POST">
                    <div class="form-field col-lg-6">

                        <input id="nom" name="nom" class="input-text js-input" type="text" required>
                        <label class="label" for="name">Nom</label>


                    </div>
                    <div class="form-field col-lg-6 ">
                        <input id="email" name="email" class="input-text js-input" type="email" required>
                        <label class="label" for="email">E-mail</label>
                    </div>
                    <div class="form-field col-lg-6 ">
                        <input id="objet" name="objet" class="input-text js-input" type="text" required>
                        <label class="label" for="company">Type</label>
                    </div>
                    <div class="form-field col-lg-6 ">
                        <input id="phone" name="phone" class="input-text js-input" type="number" value="+243" required>
                        <label class="label" for="phone">Numero de Telephone</label>
                    </div>
                     <div class="form-field col-lg-6">
                        <select id="typeReservation" name="typeReservation" class="input-text js-input" required>
                            <option value="">Sélectionner le type de réservation</option>
                            <option value="mariage">Mariage</option>
                            <option value="babyShower">Baby Shower</option>
                            <option value="studioPhoto">Studio Photo</option>
                            <option value="autre">Autre</option>
                        </select>
                        <label class="label" for="typeReservation">Type de réservation</label>
                    </div>
                    <div class="form-field col-lg-6">
                        <input id="montantReservation" name="montantReservation" class="input-text js-input" type="number" step="0.01" required>
                        <label class="label" for="montantReservation">Montant de la réservation</label>
                    </div>
                    <div class="form-field col-lg-12">
                        <input id="message" name="message" class="input-text js-input" type="text" required>
                        <label class="label" for="message">Message</label>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="invalidCheck2" required>
                            <label class="form-check-label" for="invalidCheck2">
                                Agree to terms and conditions
                            </label>
                        </div>
                    </div>
                    <div class="form-field col-lg-12">
                        <button type="submit" class="submit-btn">Réserver</button>
                    </div>
                </form>


                <style>
                    .get-in-touch {
                        max-width: 800px;
                        margin: 50px auto;
                        position: relative;

                    }

                    .get-in-touch .title {
                        text-align: center;
                        text-transform: uppercase;
                        letter-spacing: 3px;
                        font-size: 3.2em;
                        line-height: 48px;
                        padding-bottom: 48px;
                        color: transparent;
                        /* Utiliser transparent pour le texte */
                        background: linear-gradient(to right, #f4524d 0%, #5543ca 100%);
                        /* Simplifie les préfixes */
                        -webkit-background-clip: text;
                        background-clip: text;
                        -webkit-text-fill-color: transparent;
                    }

                    .contact-form .form-field {
                        position: relative;
                        margin: 32px 0;
                    }

                    .contact-form .input-text {
                        display: block;
                        width: 100%;
                        height: 36px;
                        border-width: 0 0 2px 0;
                        border-color: #5543ca;
                        font-size: 18px;
                        line-height: 26px;
                        font-weight: 400;
                    }

                    .contact-form .input-text:focus {
                        outline: none;
                    }

                    .contact-form .input-text:focus+.label,
                    .contact-form .input-text.not-empty+.label {
                        -webkit-transform: translateY(-24px);
                        transform: translateY(-24px);
                    }

                    .contact-form .label {
                        position: absolute;
                        left: 20px;
                        bottom: 11px;
                        font-size: 18px;
                        line-height: 50px;
                        font-weight: 400;
                        color: #5543ca;
                        cursor: text;
                        transition: -webkit-transform .2s ease-in-out;
                        transition: transform .2s ease-in-out;
                        transition: transform .2s ease-in-out,
                            -webkit-transform .2s ease-in-out;
                    }

                    .contact-form .submit-btn {
                        display: inline-block;
                        background-color: #000;
                        background-image: linear-gradient(125deg, #a72879, #064497);
                        color: #fff;
                        text-transform: uppercase;
                        letter-spacing: 2px;
                        font-size: 16px;
                        padding: 8px 16px;
                        border: none;
                        width: 200px;
                        cursor: pointer;
                    }
                </style>
            </section>

        </div>

    </main>

    <?php include('footer.php');  ?>
    <script>
        function whatsapp() {
            var nom = document.getElementById("nom").value;
            var email = document.getElementById("email").value;
            var objet = document.getElementById("objet").value;
            var phone = document.getElementById("phone").value;
            var message = document.getElementById("message").value;

            // Vérification pour éviter des valeurs vides
            if (!nom || !email || !objet || !phone || !message) {
                swal({
                    title: "Erreur !",
                    text: "Veuillez remplir tous les champs.",
                    icon: "error",
                });
                return; // Sortir de la fonction si un champ est vide
            }

            // Encodage des informations pour l'URL
            var whatsappurl = "https://wa.me/243985138001?text=" +
                encodeURIComponent("Nom du client: " + nom + "\n" +
                    "Email: " + email + "\n" +
                    "Objet: " + objet + "\n" +
                    "Numéro de téléphone: " + phone + "\n" +
                    "Message: " + message);

            window.open(whatsappurl, "_blank"); // Ouvrir le lien dans un nouvel onglet

            swal({
                title: "Bien joué !",
                text: "Vous avez cliqué sur le bouton !",
                icon: "success",
            });
        }
    </script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>

    </script>
    <script src="https://smtpjs.com/v3/smtp.js">
    </script>
    <script src="js/bootstrap.js">

    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>
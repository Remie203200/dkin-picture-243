<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $nomClient = htmlspecialchars(strip_tags(trim($_POST["nomClient"])));
    $adresseClient = htmlspecialchars(strip_tags(trim($_POST["adresseClient"])));
    $telephoneClient = htmlspecialchars(strip_tags(trim($_POST["telephoneClient"])));
    $emailClient = filter_var($_POST["emailClient"], FILTER_SANITIZE_EMAIL);
    $formuleChoisie = htmlspecialchars(strip_tags(trim($_POST["formuleChoisie"])));
    $montantBase = filter_var($_POST["montantBase"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $signatureClient = htmlspecialchars(strip_tags(trim($_POST["signatureClient"])));
    $nomSignataire = htmlspecialchars(strip_tags(trim($_POST["nomSignataire"])));
    $dateSignature = htmlspecialchars(strip_tags(trim($_POST["dateSignature"])));


    // Validate email
    if (!filter_var($emailClient, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format d'email invalide.');</script>";
    } else {
        // Process the data or display a success message
        echo "<script>alert('Formulaire soumis avec succès !');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrat de Prestation – dkin_picture243</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #343a40;
        }

        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        h2 {
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
        }

        h3 {
            color: #007bff;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-top: 10px;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        select,
        textarea,
        input[type="date"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        select {
            appearance: none;
            /* Remove default arrow */
            background-image: url('data:image/svg+xml;charset=UTF-8,<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 10L12 15L17 10" stroke="%23343a40" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 30px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        #eventInput {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background-color: #f8f9fa;
        }

        #eventDetails {
            margin-top: 20px;
        }

        #eventDetails label {
            font-weight: bold;
            color: #495057;
        }

        @media print {

            button#printButton,
            button#whatsappButton {
                display: none;
            }
        }
    </style>
    <script>
    function calculateAmounts() {
        var formuleChoisie = document.getElementById('formuleChoisie').value;
        var montantBase = parseFloat(document.getElementById('montantBase').value) || 0;
        var taxe = 0.02; // 2% taxe
        var acompteRate = 0.80; // 80% acompte

        var montantTotal = montantBase;

        // Appliquer les ajustements de prix selon la formule choisie
        switch (formuleChoisie) {
            case 'CLASSIC':
                montantTotal = montantBase * 1.5; // Exemple: 50% plus cher
                break;
            case 'VIP':
                montantTotal = montantBase * 2; // Exemple: 100% plus cher
                break;
        }

        // Calculer la taxe et l'ajouter au montant total
        montantTotal += montantTotal * taxe;

        // Calculer l'acompte
        var acompteExige = montantTotal * acompteRate;

        // Afficher les résultats
        document.getElementById('montantTotal').value = montantTotal.toFixed(2);
        document.getElementById('acompteExige').value = acompteExige.toFixed(2);
    }

    function addEventField() {
        var eventType = document.getElementById('eventType').value;
        var eventDate = document.getElementById('eventDate').value;

        if (eventType && eventDate) {
            var eventDetails = document.getElementById('eventDetails');
            var newEvent = document.createElement('div');
            newEvent.innerHTML = `
                <label>${eventType}: ${eventDate}</label>
                <input type="hidden" name="eventTypes[]" value="${eventType}">
                <input type="hidden" name="eventDates[]" value="${eventDate}">
            `;
            eventDetails.appendChild(newEvent);

            // Clear input fields
            document.getElementById('eventType').value = '';
            document.getElementById('eventDate').value = '';
        } else {
            alert('Veuillez sélectionner un type d\'événement et une date.');
        }
    }

    function showThankYouMessage() {
        alert("Merci d'avoir rempli le contrat. Votre réservation est en cours de traitement !");
    }
    </script>
</head>

<body>
    <?php
    include('header.php');
    ?>
    <div class="container">
        <h2 data-aos="fade-down">📸 Contrat de Prestation – dkin_picture243</h2>
        <hr>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <h3 data-aos="fade-right">📅 Informations générales</h3>
            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <label for="nomClient">• Nom du client :</label>
                    <input type="text" id="nomClient" name="nomClient" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="adresseClient">• Adresse :</label>
                    <input type="text" id="adresseClient" name="adresseClient" class="form-control">
                </div>
            </div>

            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <label for="telephoneClient">• Téléphone / WhatsApp :</label>
                    <input type="number" id="telephoneClient" name="telephoneClient" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="emailClient">• Email :</label>
                    <input type="email" id="emailClient" name="emailClient" class="form-control" required>
                </div>
            </div>

            <hr>
            <h3 data-aos="fade-right">🎥 Prestataire :</h3>
            <p data-aos="fade-up">Nom de l’agence : dkin_picture243</p>
            <p data-aos="fade-up">Services proposés : Photographie et vidéographie</p>

            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <label for="formuleChoisie">Formule choisie :</label>
                    <select id="formuleChoisie" name="formuleChoisie" onchange="calculateAmounts()"
                        class="form-control">
                        <option value="BASIC">BASIC</option>
                        <option value="CLASSIC">CLASSIC</option>
                        <option value="VIP">VIP</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="montantBase">Montant de base :</label>
                    <input type="number" id="montantBase" name="montantBase" value="100" oninput="calculateAmounts()"
                        class="form-control"> $ USD
                </div>
            </div>

            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <label for="montantTotal">Montant total :</label>
                    <input type="text" id="montantTotal" name="montantTotal" readonly class="form-control"> $ USD
                </div>
                <div class="col-md-6">
                    <label for="acompteExige">Acompte exigé (80 %) :</label>
                    <input type="text" id="acompteExige" name="acompteExige" readonly class="form-control"> $ USD
                </div>
            </div>

            <hr>
            <h3 data-aos="fade-right">📝 Détails des événements couverts :</h3>
            <p data-aos="fade-up">Veuillez indiquer les dates convenues ci-dessous :</p>

            <div id="eventInput" data-aos="fade-up">
                <div class="row">
                    <div class="col-md-6">
                        <label for="eventType">Type d'événement :</label>
                        <select id="eventType" class="form-control">
                            <option value="">Sélectionner un événement</option>
                            <option value="Mariage">Mariage</option>
                            <option value="Baby Shower">Baby Shower</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="eventDate">Date de l'événement :</label>
                        <input type="date" id="eventDate" class="form-control">
                    </div>
                </div>
                <button type="button" onclick="addEventField()" class="btn btn-primary mt-3">Ajouter</button>
            </div>

            <div id="eventDetails">
                <!-- Existing events will be displayed here -->
            </div>
            <hr>
            <h3 data-aos="fade-right">📦 Modalités de livraison</h3>
            <ul data-aos="fade-up">
                <li>Les photos seront livrées sur un support amovible fourni par le client ou transmises via WhatsApp.
                </li>
                <li>Aucun privilège additionnel n’est inclus dans la formule BASIC.</li>
            </ul>

            <hr>
            <h3 data-aos="fade-right">📌 Conditions générales</h3>
            <ul data-aos="fade-up">
                <li>Le client comprend qu’en choisissant la formule BASIC, il ne bénéficiera pas des avantages des
                    formules
                    CLASSIC ou PREMIUM.</li>
                <li>Le montant restant est à verser à la remise des fichiers.</li>
                <li>Toute annulation doit être faite au moins 7 jours avant le premier événement pour un remboursement
                    partiel.</li>
            </ul>

            <hr>
            <h3 data-aos="fade-right">🖊️ Signature</h3>

            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <label for="nomSignataire">Je soussigné(e) :</label>
                    <input type="text" id="nomSignataire" name="nomSignataire" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="dateSignature">Date de signature :</label>
                    <input type="text" id="dateSignature" name="dateSignature" class="form-control" required>
                </div>
            </div>

            <label for="signatureClient" data-aos="fade-up">Signature du client :</label>
            <input type="text" id="signatureClient" name="signatureClient" class="form-control" data-aos="fade-up"
                required>


            <hr>

            <button id="printButton" onclick="window.print(); showThankYouMessage();" class="btn btn-info"
                data-aos="zoom-in" type="submit">Imprimer le
                contrat</button>
        </form>
    </div>
    <?php
    include('footer.php');
    ?>
    <script src="https://smtpjs.com/v3/smtp.js">
    </script>
    <script src="js/bootstrap.js">

    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init();
    </script>
    <script>

    </script>

</body>

</html>
    </script>

</body>

</html>

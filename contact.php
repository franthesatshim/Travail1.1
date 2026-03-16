<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
?>
    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <title>Merci - Franthesa</title>
        <link rel="stylesheet" href="style.css">
        <style>
            body {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                background: linear-gradient(135deg, #ffffff 0%, #fce4ec 100%);
            }

            .confirmation-card {
                background: #fff;
                padding: 50px;
                border-radius: 30px;
                text-align: center;
                box-shadow: 0 20px 40px rgba(216, 27, 96, 0.15);
                max-width: 500px;
                width: 90%;
                border: 1px solid #fce4ec;
            }

            .data-box {
                text-align: left;
                background: #fff9fa;
                padding: 20px;
                border-radius: 15px;
                margin: 20px 0;
                border-left: 5px solid #d81b60;
            }

            .data-label {
                font-weight: 700;
                color: #d81b60;
                font-size: 12px;
                text-transform: uppercase;
            }
        </style>
    </head>

    <body>
        <div class="confirmation-card">
            <h2>Message Envoyé !</h2>
            <div class="data-box">
                <span class="data-label">De :</span>
                <p><?php echo $nom; ?> (<?php echo $email; ?>)</p>
            </div>
            <div class="data-box">
                <span class="data-label">Message :</span>
                <p><?php echo nl2br($message); ?></p>
            </div>
            <a href="index.html" style="display:inline-block; margin-top:20px; color:#d81b60; font-weight:bold; text-decoration:none;">← Retour au site</a>
        </div>
    </body>

    </html>
<?php
} else {
    header("Location: index.html");
}
?>
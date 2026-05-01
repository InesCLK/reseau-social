<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/pooReseauSocial/public/style.css">
    <title>Connnexion</title>
</head>

<body>
    <header>
        <!-- <h2>Créer un compte</h2> -->

    </header>

    <!-- <form method="POST">
        <input name="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Mot de passe" required>
        <button>S'inscrire</button> -->
   <div class="auth-container">
    <div class="auth-left">
        <h1>Create your Account</h1>
        <p>Share your content and connect.</p>
    </div>

    <div class="auth-right">
        <h2>Sign Up</h2>

        <!-- ✅ ICI -->
        <form method="POST" action="/pooReseauSocial/public/index.php/register">

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">S'inscrire</button>
        </form>

    </div>
</div>
    </div>
</div>

</body>

</html>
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
        <!-- <h2 class="login-title">Connecte toi! </h2>
</header>
    <form method="post">
        <input name="email" placeholder="email">
        <input name="password" type="password" placeholder="password">
        <button type=submit>Connexion</button>
    </form> -->
        <div class="login-container">

            <div class="login-left">
                <div class="image-card"></div>
            </div>

            <div class="login-right">
                <h2>Welcome back</h2>

                <form method="POST" action="/pooReseauSocial/public/index.php/login">
                    <input type="email" name="email" placeholder="Email address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" class="main-btn">Connexion</button>

                </form>



                <p class="link">
                    Don't have an account ?
                    <a href="/pooReseauSocial/public/index.php/register">Sign Up</a>
                </p>
            </div>

        </div>
</body>

</html>
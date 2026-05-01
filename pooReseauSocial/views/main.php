<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/pooReseauSocial/public/style.css">
    <title>Accueil</title>
</head>


   
  <body class="feed">

<header class="topbar">

    <div class="topbar-left">
        <h2 class="logo">MSN</h2>
    </div>

    <div class="topbar-center">
        <input type="text" placeholder="Rechercher...">
    </div>

    <div class="topbar-right">
        <nav>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Profil</a></li>
                <li><a href="#">Messages</a></li>
                <li><a href="/pooReseauSocial/public/index.php/logout">Logout</a></li>
            </ul>
        </nav>
    </div>

</header>
<div class="layout">

    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">
  
        <p>Bienvenue sur ton profil</p>

        <div class="photos">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </aside>

    <!-- FEED -->
    <main class="feed-content">

        <section class="create-post">
            <form method="POST" action="/pooReseauSocial/public/index.php/contenu">
                <h1>Tes posts</h1>
                <input type="text" name="titre" placeholder="Titre...">
                <textarea name="contenu" placeholder="Quoi de neuf ?"></textarea>
                <button>Publier</button>
            </form>
        </section>

        <section class="posts">
            <?php $posts = $posts ?? []; ?>
            <?php foreach ($posts as $post): ?>
                <article class="post">
                    <h4><?= $post['titre'] ?></h4>
                    <p><?= $post['contenu'] ?></p>
                </article>
            <?php endforeach; ?>
        </section>

    </main>

</div>

</body>


</html>
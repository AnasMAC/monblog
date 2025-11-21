<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Mon Blog</title>
</head>

<body>
    <div id="global">
        <header>
            <a href="index.php">
                <h1 id="titreBlog">Mon Blog</h1>
            </a>
            <p>Je vous souhaite la bienvenue sur ce modeste blog.</p>
        </header>
        <div id="contenu">

            <?php
            try {
                // Improved database connection with error handling
                $bdd = new PDO(
                    'mysql:host=localhost;dbname=monblog;charset=utf8',
                    'root',
                    '',
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                // Prepared statement for security
                $requete = $bdd->prepare(
                    'SELECT BIL_ID as id, BIL_DATE as date, BIL_TITRE as titre, BIL_CONTENU as contenu 
         FROM T_BILLET 
         ORDER BY BIL_ID DESC'
                );
                $requete->execute();
                $billets = $requete->fetchAll(PDO::FETCH_ASSOC);

                foreach ($billets as $billet): ?>
                    <article>
                        <header>
                            <h1 class="titreBillet"><?= htmlspecialchars($billet['titre']) ?></h1>
                            <time><?= htmlspecialchars($billet['date']) ?></time>
                        </header>
                        <p><?= nl2br(htmlspecialchars($billet['contenu'])) ?></p>
                    </article>
                    <hr />
            <?php endforeach;
            } catch (PDOException $e) {
                echo "Erreur de connexion : " . $e->getMessage();
            }
            ?>
        </div> <!-- #contenu -->
        <footer id="piedBlog">
            Blog réalisé avec PHP, HTML5 et CSS.
        </footer>
    </div> <!-- #global -->
</body>

</html>
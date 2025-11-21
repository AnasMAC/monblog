<?php $titre = 'Mon Blog'; ?>
<?php ob_start(); ?>
<?php foreach ($billets as $billet): ?>
    <article>
        <header>
            <h1 class="titreBillet"><?= htmlspecialchars($billet['titre']) ?></h1>
            <time><?= htmlspecialchars($billet['date']) ?></time>
        </header>
        <p><?= nl2br(htmlspecialchars($billet['contenu'])) ?></p>
    </article>
    <hr />
<?php endforeach; ?>
<?php $contenu = ob_get_clean(); ?>
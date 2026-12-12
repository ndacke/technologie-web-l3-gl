<?php if ($message !== null): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<a class="btn btn-primary mb-3" href="index.php?action=ajouter">+ Ajouter un étudiant</a>

<table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>Matricule</th><th>Prénom</th><th>Nom</th><th>E-mail</th><th>Classe</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($etudiants as $etudiant): ?>
        <tr>
            <td><?= htmlspecialchars($etudiant["matricule"]) ?></td>
            <td><?= htmlspecialchars($etudiant["prenomEtudiant"]) ?></td>
            <td><?= htmlspecialchars($etudiant["nomEtudiant"]) ?></td>
            <td><?= htmlspecialchars($etudiant["emailEtudiant"]) ?></td>
            <td><?= htmlspecialchars($etudiant["classe"]) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="index.php?action=modifier&amp;id=<?= $etudiant["idEtudiant"] ?>">Modifier</a>
                <form class="d-inline" method="post" action="index.php?action=supprimer" onsubmit="return confirm('Supprimer cet étudiant ?')">
                    <input type="hidden" name="id" value="<?= $etudiant["idEtudiant"] ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p class="text-secondary">Effectif : <?= count($etudiants) ?></p>

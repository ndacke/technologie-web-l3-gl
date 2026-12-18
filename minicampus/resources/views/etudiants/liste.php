<?php

/** @var Illuminate\Database\Eloquent\Collection $etudiants  */ ?>

<?php include __DIR__ . '/../header.php'; ?>

<a class="btn btn-primary mb-3" href="<?= url("/etudiants/create") ?>">+ Ajouter un étudiant</a>

<table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>Matricule</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>E-mail</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= htmlspecialchars($etudiant["matricule"]) ?></td>
                <td><?= htmlspecialchars($etudiant["prenomEtudiant"]) ?></td>
                <td><?= htmlspecialchars($etudiant["nomEtudiant"]) ?></td>
                <td><?= htmlspecialchars($etudiant["emailEtudiant"]) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="<?= url("/etudiants/" . $etudiant["idEtudiant"] . "/edit") ?>">Modifier</a>
                    <form class="d-inline" method="post" action="<?= url("/etudiants/" . $etudiant["idEtudiant"]) ?>" onsubmit="return confirm('Supprimer cet étudiant ?')">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE'); ?>
                        <input type="hidden" name="id" value="<?= $etudiant["idEtudiant"] ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="text-secondary">Effectif : <?= count($etudiants) ?></p>

<?php include __DIR__ . '/../footer.php'; ?>
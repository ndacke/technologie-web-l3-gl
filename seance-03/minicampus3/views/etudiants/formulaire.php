<?php $champs = ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"]; ?>
<form method="post" action="<?= htmlspecialchars($adresse) ?>" style="max-width: 640px">
    <?php foreach ($champs as $champ => $libelle): ?>
        <div class="mb-3">
            <label class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
            <input class="form-control <?= isset($erreurs[$champ]) ? "is-invalid" : "" ?>" type="text"
                   id="<?= $champ ?>" name="<?= $champ ?>" value="<?= htmlspecialchars($etudiant[$champ]) ?>">
            <?php if (isset($erreurs[$champ])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($erreurs[$champ]) ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="mb-3">
        <label class="form-label" for="classe">Classe</label>
        <select class="form-select <?= isset($erreurs["classe"]) ? "is-invalid" : "" ?>" id="classe" name="classe">
            <option value="">-- choisir --</option>
            <?php foreach ($classes as $classe): ?>
                <option <?= $classe === $etudiant["classe"] ? "selected" : "" ?>><?= htmlspecialchars($classe) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs["classe"])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($erreurs["classe"]) ?></div>
        <?php endif; ?>
    </div>

    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-link" href="index.php">Annuler</a>
</form>

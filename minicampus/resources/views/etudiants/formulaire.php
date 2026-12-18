<?php /** @var \App\Models\Etudiant $etudiant */ ?>
<?php /** @var string  $urlRedirect */ ?>
<?php include __DIR__ . '/../header.php';

 ?>

<?php  
    $champs =  ["matricule" => "Matricule", "prenomEtudiant" => "Prénom", "nomEtudiant" => "Nom", "emailEtudiant" => "E-mail"]; 
?>

<form method="post" action="<?= $urlRedirect ?>" style="max-width: 640px">
    <?=  csrf_field() ?>
    <?php if( $etudiant->exists) : ?>
            <?= method_field('PUT'); ?>
    <?php endif; ?>

    <?php foreach ($champs as $champ => $libelle): ?>
        <div class="mb-3">
            <label  class="form-label" for="<?= $champ ?>"><?= $libelle ?></label>
            <input <?= $champ == 'matricule' ? "disabled" :"" ?> class="form-control" type="text"
                id="<?= $champ ?>" name="<?= $champ ?>" value="<?= $etudiant[$champ] ?>">
        </div>
    <?php endforeach; ?>

    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-danger" href="<?= url('/etudiants') ?>">Annuler</a>
</form>


<?php include __DIR__ . '/../footer.php'; ?>
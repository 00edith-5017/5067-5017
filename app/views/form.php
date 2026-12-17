<h1>Enregistrer une intervention</h1>
<form action="enregistrer" method=POST>
    <p>Chauffeur: <select name="chauffeur" id="chauffeur">
        <?php foreach($chauffeurs as $chauffeur): ?>
            <option value="<?= $chauffeur['nom'] ?>"><?= $chauffeur['nom'] ?></option>
        <?php endforeach ;?>
    </select></p>
    <p>Tracteur: <select name="tracteur" id="tracteur">
        <?php foreach($tracteurs as $tracteur): ?>
            <option value="<?= $tracteur['plaque'] ?>"><?= $tracteur['plaque'] ?></option>
        <?php endforeach ;?>
    </select></p>
    <p>Parcelle: <input type="text" name="parcelle" value="Ambohimanarina"> de <input type="number" name="ha">ha</p>
    <p>Le <input type="date" name="date_debut" value="2026-12-12"> au <input type="date" name="date_fin" value="2026-12-14"></p>
    <p>A partir de <input type="time" name="heure_debut" value="07:30"> jusqu'a <input type="time" name="heure_fin" value="15:00"></p>
    <p>Recette: <input type="number" name="recette" value="500000">Ar</p>
    <p>Gasoil: <input type="number" name="gasoil" value="150000">Ar</p>
    <input type="submit" value="Enregistrer">
    <a href="/salaire">Voir salaire</a>
</form>
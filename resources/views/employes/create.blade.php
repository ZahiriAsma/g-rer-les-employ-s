<form method="POST" action="{{ route('employes.store') }}">
@csrf
<input name="nom" placeholder="Nom">
<input name="prenom" placeholder="Prénom">
<input name="poste" placeholder="Poste">
<input name="salaire"  placeholder="salaire" type="number">
<input name="date_embauche" type="date">
<button>Ajouter</button>
</form>

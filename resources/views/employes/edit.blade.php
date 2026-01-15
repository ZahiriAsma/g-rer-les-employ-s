<form method="POST" action="{{ route('employes.update',$employe->id) }}">
@csrf @method('PUT')
<input name="nom" value="{{ $employe->nom }}">
<input name="prenom" value="{{ $employe->prenom }}">
<input name="poste" value="{{ $employe->poste }}">
<input name="salaire" value="{{ $employe->salaire }}">
<input name="date_embauche" value="{{ $employe->date_embauche }}">
<button>Modifier</button>
</form>

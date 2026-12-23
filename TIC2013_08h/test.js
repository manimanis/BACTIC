function validerSaisieNotes() {
	let num_eleve, matiere, dc, ds;
	
	num_eleve = document.getElementById('num_eleve').value;
	matiere = document.getElementById('matiere').selectedIndex;
	dc = parseFloat(document.getElementById('dc').value);
	ds = parseFloat(document.getElementById('ds').value);
	
	if (num_eleve.length != 5 || num_eleve.substring(0, 3) != '4SI' || isNaN(num_eleve.substring(3, 5))) {
		alert("Le nom de l'élève doit commencer par 4SI suivi de deux chiffres !");		
		return false;
	}
	
	if (matiere == 0) {
		alert("Sélectionner une matière");
		return false;
	}
	
	if (isNaN(dc) || dc < 0 || dc > 20) {
		alert("Taper une note dans l'intervalle [0..20]");
		return false;
	}
	
	if (isNaN(ds) || ds < 0 || ds > 20) {
		alert("Taper une note dans l'intervalle [0..20]");
		return false;
	}
	
	return true;
}

function validerBulletin() {
	let num_eleve;
	
	num_eleve = document.getElementById('num_eleve').value;

	if (num_eleve.length != 5 || num_eleve.substring(0, 3) != '4SI' || isNaN(num_eleve.substring(3, 5))) {
		alert("Le nom de l'élève doit commencer par 4SI suivi de deux chiffres !");		
		return false;
	}
	
	return true;
}
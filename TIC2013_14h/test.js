// JavaScript Document
function valider() {
	let ncin, equip;
	
	ncin = document.getElementById('ncin').value;
	equip = document.getElementById('equip').selectedIndex;
	
	if (ncin.length != 8 || isNaN(ncin) || (ncin.substring(0, 0 + 1) != '0' && ncin.substring(0, 0 + 1) != 1)) {
		alert("Le numéro de carte d'identité doit être un nombre composé de 8 chiffres commençant par 0 ou 1");
		return false;
	}
	
	if (equip == 0) {
		alert("Veuillez sélectionner un équipement");
		return false;
	}
	
	return true;
}
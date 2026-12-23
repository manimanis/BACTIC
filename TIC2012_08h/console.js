function checkedRadio(radio) {
  for (let i = 0; i < radio.length; i++) {
    if (radio[i].checked) {
      return radio[i].value;
    }
	}
	return '';
}

function verif_inscription() {
  let num = document.getElementById('num').value;
  let nom = document.getElementById('nom').value;
  let prenom = document.getElementById('prenom').value;
  let genre = checkedRadio(document.getElementsByName('genre'));
  let niv = document.getElementById('niv').value;

  if (num.length != 4 || isNaN(num) || !estNumerique(num)) {
    alert("Donner un numéro composé de 4 chiffres.");
    return false;
  }

  if (nom.length == 0 || !estAlpha(nom)) {
    alert("Donner un nom composé uniquement de lettres.");
    return false;
  }

  if (prenom.length == 0 || !estAlpha(prenom)) {
    alert("Donner un prénom composé uniquement de lettres.");
    return false;
  }

  if (genre == '') {
    alert("Sélectionner un genre SVP!");
    return false;
  }

  if (niv == -1) {
    alert("Sélectionner un niveau SVP!");
    return false;
  }

  return true;
}

function verif_votes() {
  let num = document.getElementById('num').value;
  let cf = checkedRadio(document.getElementsByName('cf'));
  let cg = checkedRadio(document.getElementsByName('cg'));

  if (num.length != 4 || isNaN(num) || !estNumerique(num)) {
    alert("Donner un numéro composé de 4 chiffres.");
    return false;
  }

  if (cf == '' || cg == '') {
    alert("Sélectionner un candidat de chaque genre SVP!");
    return false;
  }

  return true;
}

function estAlpha(ch) {
  for (let i = 0; i < ch.length; i++) {
    let c = ch.substring(i, i + 1);
    let v = (c >= 'a' && c <= 'z') ||
      (c >= 'A' && c <= 'Z') ||
      (c == ' ');
    if (!v) return false;
  }
  return true;
}

function estNumerique(ch) {
  for (let i = 0; i < ch.length; i++) {
    let c = ch.substring(i, i + 1);
    let v = (c >= '0' && c <= '9');
    if (!v) return false;
  }
  return true;
}
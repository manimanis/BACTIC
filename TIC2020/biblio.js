function estNumerique(ch) {
  for (let i = 0; i < ch.length; i++) {
    let c = ch.substring(i, i + 1);
    let v = (c >= '0' && c <= '9');
    if (!v) return false;
  }
  return true;
}

function estAlphabetique(ch) {
  for (let i = 0; i < ch.length; i++) {
    let c = ch.substring(i, i + 1);
    let v = (c >= 'A' && c <= 'Z') || (c >= 'a' && c <= 'z');
    if (!v) return false;
  }
  return true;
}

function estTelephone(ch) {
  return ch.length == 8 && estNumerique(ch) && ch.substring(0, 0 + 1) > '1';
}

function estMotPasse(ch) {
  return ch.length == 6 && ch.indexOf(' ') == -1;
}

function verif1() {
  let nom = document.getElementById('nom').value;
  let prenom = document.getElementById('prenom').value;
  let tel = document.getElementById('tel').value;
  let adresse = document.getElementById('adresse').value;
  let motpass = document.getElementById('motpass').value;
  let motpass2 = document.getElementById('motpass2').value;

  if (nom.length < 3 || !estAlphabetique(nom)) {
    alert("Le nom doit être composé d'au minimum 3 lettres alphabétiques.");
    return false;
  }

  if (prenom.length < 3 || !estAlphabetique(prenom)) {
    alert("Le prénom doit être composé d'au minimum 3 lettres alphabétiques.");
    return false;
  }

  if (!estTelephone(tel)) {
    alert("Le numéro de téléphone doit être composé de 8 chiffres.");
    return false;
  }

  if (adresse.length < 10) {
    alert("L'adresse doit comporter 10 caractères au minimum.");
    return false;
  }

  if (!estMotPasse(motpass)) {
    alert("Le mot de passe doit être composé de 6 caractères sans espaces.");
    return false;
  }

  if (motpass != motpass2) {
    alert("Les mots de passes ne sont pas identiques.");
    return false;
  }

  return true;
}


function verif2() {
  let idpizza = document.getElementById('idpizza').value;
  let qtecmd = Number(document.getElementById('qtecmd').value);
  let tel = document.getElementById('tel').value;
  let motpass = document.getElementById('motpass').value;

  if (idpizza == '') {
    alert("Sélectionner le type du pizza.");
    return false;
  }

  if (isNaN(qtecmd) || qtecmd < 1 || qtecmd > 5) {
    alert("la quantité doit être comprise entre 1 et 5.");
    return false;
  }

  if (!estTelephone(tel)) {
    alert("Le numéro de téléphone doit être composé de 8 chiffres.");
    return false;
  }
  
  if (!estMotPasse(motpass)) {
    alert("Le mot de passe doit être composé de 6 caractères sans espaces.");
    return false;
  }

  return true;
}
function estNumTel(ch) {
  if (isNaN(ch) || Number(ch) != ch || ch.length != 8) {
    return false;
  }
  return true;
}

function verif() {
  let nom_prenom = document.getElementById('nom_prenom').value;
  let age = Number(document.getElementById('age').value);
  let diplome = document.getElementById('diplome').value;
  let specialite = document.getElementById('specialite').value;;
  let tel = document.getElementById('tel').value;

  if (nom_prenom == '') {
    alert('Indiquer votre nom et prénom!');
    return false;
  }

  if (isNaN(age) || age < 18 || age > 60) {
    alert('Indiquer un age entre 18 et 60!');
    return false;
  }

  if (diplome == '') {
    alert('Sélectionner votre diplôme!');
    return false;
  }

  if (specialite == '') {
    alert('Indiquer votre spécialité!');
    return false;
  }

  if (!estNumTel(tel)) {
    alert('Indiquer un numéro de téléphone!');
    return false;
  }

  return true;
}
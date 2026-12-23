function estCIN(ch) {
  if (ch.length != 8) {
    return false;
  }
  for (let i = 0; i < ch.length; i++) {
    if (ch.charAt(i) < '0' || ch.charAt(i) > '9') {
      return false;
    }
  }
  return true;
}

function estMatricule(ch) {
  ch = ch.toUpperCase();
  let p = ch.indexOf('TU');
  // Le matricule doit contenir TU
  // Le symbole TU ne doit pas être situé à la fin de la chaine
  if (p == -1 || p == ch.length - 1) {
    return false;
  }
  let v1 = ch.substring(0, p);
  let v2 = ch.substring(p+2);
  if (v1 == '' || isNaN(v1) || Number(v1) != v1 || v1 <= 0) {
    return false;
  }
  if (v2 == '' || isNaN(v2) || Number(v2) != v2 || v2 <= 0) {
    return false;
  }

  return true;
}

function verif() {
  let num_cin = document.getElementById('num_cin').value;
  let nom = document.getElementById('nom').value;
  let prenom = document.getElementById('prenom').value;
  let matricule_voit = document.getElementById('matricule_voit').value;

  if (!estCIN(num_cin)) {
    alert('Indiquer votre numéro de CIN!');
    return false;
  }

  if (nom == '' || prenom == '') {
    alert('Indiquer votre nom et prénom!');
    return false;
  }

  if (!estMatricule(matricule_voit)) {
    alert('Indiquer le matricule de voiture xxxTUyyyy!');
    return false;
  }

  return true;
}
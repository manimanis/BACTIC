function estChiffres(ch) {
  if (ch.length === 0) {
    return false;
  }
  for (let i = 0; i < ch.length; i++) {
    if (ch[i] < "0" || ch[i] > "9") {
      return false;
    }
  }
  return true;
}

function estDateValide(ch) {
  if (ch.length !== 10) {
    return false;
  }
  if (ch[4] !== "-" || ch[7] !== "-") {
    return false;
  }

  let anneeStr = ch[0] + ch[1] + ch[2] + ch[3];
  let moisStr = ch[5] + ch[6];
  let jourStr = ch[8] + ch[9];

  if (!estChiffres(anneeStr) || !estChiffres(moisStr) || !estChiffres(jourStr)) {
    return false;
  }

  let annee = parseInt(anneeStr, 10);
  let mois = parseInt(moisStr, 10);
  let jour = parseInt(jourStr, 10);

  if (annee < 1900 || annee > 2100) {
    return false;
  }
  if (mois < 1 || mois > 12) {
    return false;
  }

  let joursParMois = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
  if ((annee % 4 === 0 && annee % 100 !== 0) || annee % 400 === 0) {
    joursParMois[1] = 29;
  }

  if (jour < 1 || jour > joursParMois[mois - 1]) {
    return false;
  }

  return true;
}

function verifAjout() {
  let tel = document.getElementById("tel").value;
  let cat = document.getElementById("cat");
  let desc = document.getElementById("desc").value;

  if (tel.length !== 8 || !estChiffres(tel)) {
    alert("Le numéro de téléphone doit être composé de 8 chiffres.");
    document.getElementById("tel").focus();
    return false;
  }

  if (cat.selectedIndex === 0) {
    alert("Veuillez choisir une catégorie.");
    cat.focus();
    return false;
  }

  let texteCat = cat.options[cat.selectedIndex].text;
  if (texteCat === "Autres" && desc.trim() === "") {
    alert("Le champ Description doit être non vide pour la catégorie Autres.");
    document.getElementById("desc").focus();
    return false;
  }

  return true;
}

function verifTraitement() {
  let tel = document.getElementById("tel").value;
  let dateRep = document.getElementById("dateRep").value;

  if (tel.length !== 8 || !estChiffres(tel)) {
    alert("Le numéro de téléphone doit être composé de 8 chiffres.");
    document.getElementById("tel").focus();
    return false;
  }

  if (!estDateValide(dateRep)) {
    alert("La date de réparation doit respecter le format aaaa-mm-jj.");
    document.getElementById("dateRep").focus();
    return false;
  }

  return true;
}

function estChiffre(c) {
  return c >= "0" && c <= "9";
}

function estAlpha(ch) {
  if (ch.length === 0) {
    return false;
  }
  for (let i = 0; i < ch.length; i++) {
    let c = ch[i];
    if (!((c >= "A" && c <= "Z") || (c >= "a" && c <= "z") || c === " ")) {
      return false;
    }
  }
  return true;
}

function permisValide(p) {
  if (p.length !== 8) {
    return false;
  }
  if (p[2] !== "/") {
    return false;
  }
  for (let i = 0; i < p.length; i++) {
    if (i !== 2 && !estChiffre(p[i])) {
      return false;
    }
  }
  return true;
}

function estNoteValide(ch) {
  if (ch.length !== 1) {
    return false;
  }
  return ch[0] >= "1" && ch[0] <= "5";
}

function verif1() {
  let f = document.forms["f1"];
  let numPermis = f.numPermis.value.trim();
  let nom = f.nom.value.trim();
  let prenom = f.prenom.value.trim();

  if (!permisValide(numPermis)) {
    alert("Le numéro de permis doit respecter le format xx/xxxxx.");
    f.numPermis.focus();
    return false;
  }
  if (nom.length < 3 || nom.length > 20 || !estAlpha(nom)) {
    alert("Le nom doit être alphabétique et comporter entre 3 et 20 caractères.");
    f.nom.focus();
    return false;
  }
  if (prenom.length < 3 || prenom.length > 20 || !estAlpha(prenom)) {
    alert("Le prénom doit être alphabétique et comporter entre 3 et 20 caractères.");
    f.prenom.focus();
    return false;
  }
  let genreOk = false;
  for (let i = 0; i < f.genre.length; i++) {
    if (f.genre[i].checked) {
      genreOk = true;
    }
  }
  if (!genreOk) {
    alert("Veuillez sélectionner un genre.");
    return false;
  }
  return true;
}

function verif2() {
  let f = document.forms["f2"];
  let numPermis = f.numPermis.value.trim();

  if (!permisValide(numPermis)) {
    alert("Le numéro de permis doit respecter le format xx/xxxxx.");
    f.numPermis.focus();
    return false;
  }
  if (f.idModele.selectedIndex === 0) {
    alert("Veuillez sélectionner un modèle de voiture.");
    f.idModele.focus();
    return false;
  }
  let securite = f.securite.value.trim();
  let conduite = f.conduite.value.trim();
  let confort = f.confort.value.trim();

  if (!estNoteValide(securite)) {
    alert("La note de sécurité doit être un entier entre 1 et 5.");
    f.securite.focus();
    return false;
  }
  if (!estNoteValide(conduite)) {
    alert("La note de conduite doit être un entier entre 1 et 5.");
    f.conduite.focus();
    return false;
  }
  if (!estNoteValide(confort)) {
    alert("La note de confort doit être un entier entre 1 et 5.");
    f.confort.focus();
    return false;
  }
  if (!f.robot.checked) {
    alert("Veuillez cocher la case « Je ne suis pas un robot ».");
    return false;
  }
  return true;
}

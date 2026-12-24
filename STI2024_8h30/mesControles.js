function estLettre(c) {
  let maj = c.toUpperCase();
  return (maj >= "A" && maj <= "Z") || "ÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸ".indexOf(maj) !== -1;
}

function verifMdp(mdp) {
  if (mdp.length !== 6) {
    return false;
  }
  for (let i = 0; i < mdp.length; i++) {
    if (mdp[i] === " ") {
      return false;
    }
  }
  return true;
}

function inscription() {
  let nom = document.getElementById("nomMem").value;
  let email = document.getElementById("email").value.trim();
  let dateNais = document.getElementById("dateNais").value;
  let genreM = document.getElementById("genreM").checked;
  let genreF = document.getElementById("genreF").checked;
  let mdp = document.getElementById("mdp").value;
  let mdp2 = document.getElementById("mdp2").value;

  if (nom.length === 0 || nom.length > 50) {
    alert("Le nom doit contenir au maximum 50 caractères.");
    return false;
  }
  if (!estLettre(nom[0]) || !estLettre(nom[nom.length - 1])) {
    alert("Le nom doit commencer et se terminer par une lettre.");
    return false;
  }
  let nbEspaces = 0;
  for (let i = 0; i < nom.length; i++) {
    if (nom[i] === " ") {
      nbEspaces++;
    } else if (!estLettre(nom[i])) {
      alert("Le nom doit contenir uniquement des lettres et des espaces.");
      return false;
    }
  }
  if (nbEspaces < 1) {
    alert("Le nom doit contenir au minimum un espace.");
    return false;
  }

  if (email.length === 0 || email.length > 50) {
    alert("L'adresse email doit contenir au maximum 50 caractères.");
    return false;
  }
  if (!estLettre(email[0])) {
    alert("L'adresse email doit commencer par une lettre.");
    return false;
  }
  if (email.length < 4 || email.slice(-3).toLowerCase() !== ".tn") {
    alert("L'adresse email doit se terminer par .tn.");
    return false;
  }

  if (dateNais === "") {
    alert("Veuillez saisir une date de naissance.");
    return false;
  }
  let annee = parseInt(dateNais.slice(0, 4), 10);
  if (isNaN(annee) || annee < 1950 || annee > 2006) {
    alert("L'année de naissance doit être comprise entre 1950 et 2006.");
    return false;
  }

  if (!genreM && !genreF) {
    alert("Veuillez sélectionner un genre.");
    return false;
  }

  if (!verifMdp(mdp)) {
    alert("Le mot de passe doit contenir exactement 6 caractères sans espaces.");
    return false;
  }

  if (mdp !== mdp2) {
    alert("Les deux mots de passe doivent être identiques.");
    return false;
  }

  return true;
}

function choixParcelle(x) {
  document.getElementById("numPar").value = x;
}

function affectation() {
  let idMemStr = document.getElementById("idMem").value.trim();
  let mdp = document.getElementById("mdp").value;
  let idJar = document.getElementById("idJar");
  let numParStr = document.getElementById("numPar").value.trim();

  let idMem = Number(idMemStr);
  if (idMemStr === "" || !Number.isInteger(idMem) || idMem < 1) {
    alert("L'identifiant doit être un entier supérieur ou égal à 1.");
    return false;
  }

  if (!verifMdp(mdp)) {
    alert("Le mot de passe doit contenir exactement 6 caractères sans espaces.");
    return false;
  }

  if (idJar.selectedIndex <= 0) {
    alert("Veuillez sélectionner un jardin.");
    return false;
  }

  let numPar = Number(numParStr);
  if (numParStr === "" || !Number.isInteger(numPar) || numPar < 1) {
    alert("Veuillez choisir une parcelle (entier >= 1).");
    return false;
  }

  return true;
}

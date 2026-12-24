function estChiffre(c) {
  return c >= "0" && c <= "9";
}

function tousChiffres(ch) {
  if (ch.length === 0) {
    return false;
  }
  for (let i = 0; i < ch.length; i++) {
    if (!estChiffre(ch[i])) {
      return false;
    }
  }
  return true;
}

function verifImmat(immat) {
  let pos = immat.indexOf("TU");
  if (pos !== 3) {
    return false;
  }
  let a = immat.slice(0, 3);
  let b = immat.slice(5);
  if (!tousChiffres(a) || b.length < 1 || b.length > 4 || !tousChiffres(b)) {
    return false;
  }
  let valB = parseInt(b, 10);
  return valB >= 1 && valB <= 9999;
}

function verifMdp(mdp) {
  if (mdp.length !== 6) {
    return false;
  }
  if (mdp[0] < "A" || mdp[0] > "Z") {
    return false;
  }
  for (let i = 0; i < mdp.length; i++) {
    for (let j = i + 1; j < mdp.length; j++) {
      if (mdp[i] === mdp[j]) {
        return false;
      }
    }
  }
  return true;
}

function trajet() {
  let depart = document.getElementById("depart").value.trim();
  let arrivee = document.getElementById("arrivee").value.trim();
  let dateDep = document.getElementById("dateDep").value;
  let heureDep = document.getElementById("heureDep").value;
  let prixStr = document.getElementById("prix").value.trim();
  let immat = document.getElementById("immat").value.trim();
  let mdp = document.getElementById("mdp").value;

  if (depart.length < 3 || depart.length > 30) {
    alert("L'adresse de départ doit contenir entre 3 et 30 caractères.");
    return false;
  }

  if (arrivee.length < 3 || arrivee.length > 30) {
    alert("L'adresse d'arrivée doit contenir entre 3 et 30 caractères.");
    return false;
  }

  if (arrivee === depart) {
    alert("L'adresse d'arrivée doit être différente de l'adresse de départ.");
    return false;
  }

  if (dateDep === "") {
    alert("Veuillez sélectionner une date de départ.");
    return false;
  }
  let parts = dateDep.split("-");
  let anneeDep = parseInt(parts[0], 10);
  let moisDep = parseInt(parts[1], 10);
  let jourDep = parseInt(parts[2], 10);
  let auj = new Date();
  if (
    anneeDep !== auj.getFullYear() ||
    moisDep !== auj.getMonth() + 1 ||
    jourDep < auj.getDate()
  ) {
    alert("La date de départ doit être dans le mois et l'année courants, avec un jour >= aujourd'hui.");
    return false;
  }

  if (heureDep === "") {
    alert("Veuillez sélectionner une heure de départ.");
    return false;
  }

  let prix = Number(prixStr);
  if (prixStr === "" || !Number.isInteger(prix) || prix <= 0) {
    alert("Le prix doit être un entier strictement positif.");
    return false;
  }

  if (!verifImmat(immat)) {
    alert("Le N° d'immatriculation doit respecter le format aTUb (a: 3 chiffres, b: 1 à 9999).");
    return false;
  }

  if (!verifMdp(mdp)) {
    alert("Le mot de passe doit contenir 6 caractères distincts et commencer par une majuscule.");
    return false;
  }

  return true;
}

function nombrePlace() {
  let valeur = document.getElementById("nbPlace").value;
  document.getElementById("nb").textContent = valeur;
}

function maj() {
  let nbTxt = document.getElementById("nb").textContent.trim();
  let immat = document.getElementById("immat").value.trim();
  let mdp = document.getElementById("mdp").value;

  if (nbTxt === "") {
    alert("Veuillez sélectionner le nombre de places.");
    return false;
  }

  if (!verifImmat(immat)) {
    alert("Le N° d'immatriculation doit respecter le format aTUb (a: 3 chiffres, b: 1 à 9999).");
    return false;
  }

  if (!verifMdp(mdp)) {
    alert("Le mot de passe doit contenir 6 caractères distincts et commencer par une majuscule.");
    return false;
  }

  return true;
}

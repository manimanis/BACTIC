function estChiffre(c) {
  return c >= "0" && c <= "9";
}

function estLettre(c) {
  let maj = c.toUpperCase();
  return (maj >= "A" && maj <= "Z") || "ÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸ".indexOf(maj) !== -1;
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

function compterMots(ch) {
  let nb = 0;
  let dansMot = false;
  for (let i = 0; i < ch.length; i++) {
    if (ch[i] !== " ") {
      if (!dansMot) {
        nb++;
        dansMot = true;
      }
    } else {
      dansMot = false;
    }
  }
  return nb;
}

function verif1() {
  let cin = document.getElementById("cinExp").value.trim();
  let nom = document.getElementById("nomDest").value.trim();
  let adr = document.getElementById("adrDest").value.trim();
  let cp = document.getElementById("codePostal").value.trim();
  let fragileOui = document.getElementById("fragileOui").checked;
  let fragileNon = document.getElementById("fragileNon").checked;
  let trans = document.getElementById("idTrans");

  if (cin.length !== 8 || !tousChiffres(cin) || (cin[0] !== "0" && cin[0] !== "1")) {
    alert("Le CIN doit être une chaîne de 8 chiffres commençant par 0 ou 1.");
    return false;
  }

  if (nom.length < 10 || nom.length > 100) {
    alert("Le nom & prénom doit contenir entre 10 et 100 caractères.");
    return false;
  }
  for (let i = 0; i < nom.length; i++) {
    if (!estLettre(nom[i]) && nom[i] !== " ") {
      alert("Le nom & prénom doit comporter uniquement des lettres et des espaces.");
      return false;
    }
  }
  if (compterMots(nom) < 2) {
    alert("Le nom & prénom doit être composé d'au moins deux mots.");
    return false;
  }

  if (adr.length < 10 || adr.length > 100 || compterMots(adr) < 2) {
    alert("L'adresse doit contenir entre 10 et 100 caractères et au moins deux mots.");
    return false;
  }

  if (cp.length !== 4 || !tousChiffres(cp)) {
    alert("Le code postal doit être un nombre de 4 chiffres.");
    return false;
  }

  if (!fragileOui && !fragileNon) {
    alert("Veuillez indiquer si le colis est fragile.");
    return false;
  }

  if (trans.selectedIndex <= 0) {
    alert("Veuillez sélectionner un transporteur.");
    return false;
  }

  return true;
}

function estLettre(c) {
  return (c >= "A" && c <= "Z") || (c >= "a" && c <= "z");
}

function estChiffre(c) {
  return c >= "0" && c <= "9";
}

function estEntier(ch) {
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

function verif1() {
  let f = document.forms["f1"];
  if (f.codeCat.selectedIndex === 0) {
    alert("Veuillez sélectionner une catégorie.");
    f.codeCat.focus();
    return false;
  }
  let desc = f.description.value.trim();
  if (desc.length < 10 || desc.length > 100) {
    alert("La description doit comporter entre 10 et 100 caractères.");
    f.description.focus();
    return false;
  }
  if (!estLettre(desc[0]) || !estLettre(desc[desc.length - 1])) {
    alert("La description doit commencer et finir par une lettre.");
    f.description.focus();
    return false;
  }
  let tailleOk = false;
  for (let i = 0; i < f.taille.length; i++) {
    if (f.taille[i].checked) {
      tailleOk = true;
    }
  }
  if (!tailleOk) {
    alert("Veuillez sélectionner une taille.");
    return false;
  }
  let prixStr = f.prix.value.trim();
  if (prixStr.length === 0 || isNaN(prixStr)) {
    alert("Veuillez saisir un prix de location valide.");
    f.prix.focus();
    return false;
  }
  let prix = Number(prixStr);
  if (prix < 100 || prix > 2000) {
    alert("Le prix de location doit être compris entre 100 et 2000 DT.");
    f.prix.focus();
    return false;
  }
  return true;
}

function verif2() {
  let f = document.forms["f2"];
  let codeHab = f.codeHab.value.trim();
  let cin = f.cin.value.trim();
  let duree = f.duree.value.trim();

  if (!estEntier(codeHab) || Number(codeHab) < 1) {
    alert("Le code habit doit être un entier supérieur ou égal à 1.");
    f.codeHab.focus();
    return false;
  }
  if (cin.length !== 8 || !estEntier(cin) || (cin[0] !== "0" && cin[0] !== "1")) {
    alert("Le CIN doit être composé de 8 chiffres et commencer par 0 ou 1.");
    f.cin.focus();
    return false;
  }
  if (duree.length !== 1 || duree[0] < "1" || duree[0] > "4") {
    alert("La durée de location doit être un chiffre entre 1 et 4.");
    f.duree.focus();
    return false;
  }
  return true;
}

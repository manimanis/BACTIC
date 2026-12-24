function estEntierPositif(ch) {
  if (ch.length === 0) {
    return false;
  }
  let i = 0;
  while (i < ch.length) {
    if (ch[i] < "0" || ch[i] > "9") {
      return false;
    }
    i++;
  }
  return true;
}

function Test1() {
  let f = document.forms["f1"];
  if (f.IdStation.selectedIndex === 0) {
    alert("Veuillez sélectionner une station.");
    f.IdStation.focus();
    return false;
  }
  if (f.Saison.selectedIndex === 0) {
    alert("Veuillez sélectionner une saison.");
    f.Saison.focus();
    return false;
  }
  let anneeOk = false;
  for (let i = 0; i < f.Annee.length; i++) {
    if (f.Annee[i].checked) {
      anneeOk = true;
    }
  }
  if (!anneeOk) {
    alert("Veuillez sélectionner une année.");
    return false;
  }
  let tempStr = f.Temperature.value.trim();
  if (tempStr.length === 0 || isNaN(tempStr)) {
    alert("Veuillez saisir une température numérique entre -5 et 50.");
    f.Temperature.focus();
    return false;
  }
  let temp = Number(tempStr);
  if (temp < -5 || temp > 50) {
    alert("La température doit être comprise entre -5 et 50 °C.");
    f.Temperature.focus();
    return false;
  }
  let pluieStr = f.Pluie.value.trim();
  if (!estEntierPositif(pluieStr)) {
    alert("La quantité de pluie doit être un entier positif ou nul.");
    f.Pluie.focus();
    return false;
  }
  return true;
}

function Test2() {
  let f = document.forms["f2"];
  if (f.IdStation.selectedIndex === 0) {
    alert("Veuillez sélectionner une station.");
    f.IdStation.focus();
    return false;
  }
  let donneeOk = false;
  for (let i = 0; i < f.Donnee.length; i++) {
    if (f.Donnee[i].checked) {
      donneeOk = true;
    }
  }
  if (!donneeOk) {
    alert("Veuillez sélectionner une donnée climatique.");
    return false;
  }
  return true;
}

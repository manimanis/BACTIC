function estAlphanumerique(ch) {
  for (let i = 0; i < ch.length; i++) {
    let c = ch[i];
    let ok =
      (c >= 'a' && c <= 'z') ||
      (c >= 'A' && c <= 'Z') ||
      (c >= '0' && c <= '9');
    if (!ok) {
      return false;
    }
  }
  return true;
}

function estEntierPositif(ch) {
  if (ch.length === 0) {
    return false;
  }
  for (let i = 0; i < ch.length; i++) {
    let c = ch[i];
    if (c < '0' || c > '9') {
      return false;
    }
  }
  return true;
}

function verifierLogiciel(idSelect) {
  let liste = document.getElementById(idSelect);
  if (liste.selectedIndex === 0) {
    alert('Veuillez choisir un logiciel.');
    liste.focus();
    return false;
  }
  return true;
}

function verifierAjout() {
  let pseudoEl = document.getElementById('pseudo');
  let noteEl = document.getElementById('note');
  let pseudo = pseudoEl.value.trim();
  let noteStr = noteEl.value.trim();

  if (pseudo.length !== 6 || !estAlphanumerique(pseudo)) {
    alert('Le pseudo doit être composé de 6 caractères alphanumériques.');
    pseudoEl.focus();
    return false;
  }

  if (!verifierLogiciel('idlog')) {
    return false;
  }

  if (!estEntierPositif(noteStr)) {
    alert('La note doit être un entier compris entre 0 et 10.');
    noteEl.focus();
    return false;
  }

  let note = parseInt(noteStr, 10);
  if (note < 0 || note > 10) {
    alert('La note doit être un entier compris entre 0 et 10.');
    noteEl.focus();
    return false;
  }

  return true;
}

function verifierConsultation() {
  return verifierLogiciel('idlog');
}

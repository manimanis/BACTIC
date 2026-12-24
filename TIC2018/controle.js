function genererCaptcha() {
  let cpt = '';
  for (let i = 0; i < 10; i++) {
    let k = 1 + Math.trunc(26 * Math.random());
    let c;
    if (k % 2 == 0) {
      c = String.fromCharCode(64 + k);
    } else {
      c = String.fromCharCode(96 + k);
    }

    cpt = cpt + c;
  }
  document.getElementById('captcha').value = cpt;
}

function nbreLettresMaj(ch) {
  let cpt = 0;
  for (let i = 0; i < ch.length; i++) {
    if (ch[i] >= 'A' && ch[i] <= 'Z') {
      cpt++;
    }
  }
  return cpt;
}

function checkedItem(elem) {
  for (let i = 0; i < elem.length; i++) {
    if (elem[i].checked) {
      return elem[i].value;
    }
  }
  return -1;
}

function verif() {
  let h = document.getElementById('h').value;
  let acc = checkedItem(document.getElementsByName('acc'))
  let rest = checkedItem(document.getElementsByName('rest'));
  let pc = document.getElementsByName('pc')[0].checked;
  let pp = document.getElementsByName('pp')[0].checked;
  let cw = document.getElementsByName('cw')[0].checked;
  let cpt = document.getElementById('captcha').value;
  let reponse = document.getElementById('reponse').value;
  let rep = Number(reponse);

  if (h == -1) {
    alert("La sélection d'un hôtel est obligatoire!");
    return false;
  }

  if (acc == -1) {
    alert("Evaluez l'accueil!");
    return false;
  }

  if (rest == -1) {
    alert("Evaluez la restauration!");
    return false;
  }

  if (reponse.trim() == "" || isNaN(rep) || rep != nbreLettresMaj(cpt)) {
    alert("Vérifier le captcha!");
    return false;
  }

  return true;
}
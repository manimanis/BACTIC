function genererCaptcha() {
  var cpt = '';
  for (var i = 0; i < 10; i++) {
    var k = 1 + Math.trunc(26 * Math.random());
    var c;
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
  var cpt = 0;
  for (var i = 0; i < ch.length; i++) {
    if (ch.substring(i, i + 1) >= 'A' && ch.substring(i, i + 1) <= 'Z') {
      cpt++;
    }
  }
  return cpt;
}

function checkedItem(elem) {
  for (var i = 0; i < elem.length; i++) {
    if (elem[i].checked) {
      return elem[i].value;
    }
  }
  return -1;
}

function verif() {
  var h = document.getElementById('h').value;
  var acc = checkedItem(document.getElementsByName('acc'))
  var rest = checkedItem(document.getElementsByName('rest'));
  var pc = document.getElementsByName('pc')[0].checked;
  var pp = document.getElementsByName('pp')[0].checked;
  var cw = document.getElementsByName('cw')[0].checked;
  var cpt = document.getElementById('captcha').value;
  var rep = parseInt(document.getElementById('reponse').value);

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

  if (rep != nbreLettresMaj(cpt)) {
    alert("Vérifier le captcha!");
    return false;
  }

  return true;
}
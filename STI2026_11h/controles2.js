function verif1() {
  const dest = document.getElementById("dest").value;
  const DD = document.getElementById("DD").value;
  const DF = document.getElementById("DF").value;

  if (dest == "") {
    alert("Destination");
    return false;
  }

  if (DD == "") {
    alert("Date de Début");
    return false;
  }

  if (DF == "") {
    alert("Date de Fin");
    return false;
  }

  const dd = new Date(DD), df = new Date(DF), now = new Date();
  if (dd <= now) {
    alert("Date de Début");
    return false;
  }

  if (df <= dd) {
    alert("Date de Fin");
    return false;
  }

  return true;
}

function nombres() {
  document.getElementById("nb").value = document.getElementById("nbp").value + "/10";
}

function verif2() {
  const ti1 = document.getElementById("ti-1").checked; 
  const ti2 = document.getElementById("ti-2").checked;
  const idCl = document.getElementById("idCl").value;
  const np = document.getElementById("np").value;

  if (!ti1 && !ti2) {
    alert("Type d'identifiant");
    return false;
  }

  if ((ti1 && !estpass(idCl)) || (ti2 && !estcin(idCl))) {
    alert("Identifiant");
    return false;
  }

  if (np.length < 7 || !estalpha(np, true)) {
    alert("Nom & prénom");
    return false;
  }

  return true;
}

function estpass(ch) {
  ch = ch.toUpperCase();
  return ch.length == 9 && estalpha(ch[0]) && estnum(ch.substring(1));
}

function estcin(ch) {
  return ch.length == 8 && estnum(ch);
}

function estalpha(ch, esp=false) {
  ch = ch.toUpperCase();
  for (let i = 0; i < ch.length; i++) {
    if ((ch[i] < "A" || ch[i] > "Z") && (esp && ch[i] != " ")) {
      return false;
    }
  }
  return true;
}

function estnum(ch) {
  for (let i = 0; i < ch.length; i++) {
    if (ch[i] < "0" || ch[i] > "9") {
      return false;
    }
  }
  return true;
}
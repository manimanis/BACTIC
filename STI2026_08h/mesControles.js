/* la fonction "nettoyage" permet d’effacer les espaces de début et de fin
ainsi que les espaces superflus de la chaîne ch */
function nettoyage(ch)
{
  ch = ch.trim();
  while(ch.indexOf("  ") != -1 )
   {
     ch = ch.replace("  ", " ");    /* remplacer deux espaces par une seule espace */
   }
  return ch;
}

function alpha(ch) {
  ch = ch.toUpperCase();
  for (let i = 0; i < ch.length; i++) {
    const verif = ch[i] >= "A" && ch[i] <= "Z";
    if (!verif) {
      return false;
    }
  }
  return true;
}

function estnum(ch) {
  for (let i = 0; i < ch.length; i++) {
    const verif = ch[i] >= "0" && ch[i] <= "9";
    if (!verif) {
      return false;
    }
  }
  return true;
}

function alpha2(ch) {
  ch = ch.toUpperCase();
  for (let i = 0; i < ch.length; i++) {
    const verif = (ch[i] >= "A" && ch[i] <= "Z")|| ch[i] == " ";
    if (!verif) {
      return false;
    }
  }
  return true;
}

function valide1() {
  const idBij = document.getElementById("idBij").value;
  const prix = document.getElementById("prix").value;
  const c1 = document.getElementById("c1").checked;
  const c2 = document.getElementById("c2").checked;
  const c3 = document.getElementById("c3").checked;

  if (idBij.length != 5 || !alpha(idBij.substring(0, 2)) || !estnum(idBij.substring(2))) {
    alert("erreur");
    return false;
  }

  if (prix < 100) {
    document.getElementById("prix").backgroundColor = 'red';
    alert("erreur");
    return false;
  } else {
    document.getElementById("prix").backgroundColor = '';
  }

  if (!c1 && !c2 && !c3) {
    alert("erreur");
    return false;
  }

  return true;
}

function valide2() {
  const idBij = document.getElementById("idBij").value;
  const idExp = document.getElementById("idExp").value;
  const finition = document.getElementById("finition").value;
  const orig = document.getElementById("c1").checked || document.getElementById("c2").checked;
  const commentaire = nettoyage(document.getElementById("commentaire").value);

  if (idBij.length != 5 || !alpha(idBij.substring(0, 2)) || !estnum(idBij.substring(2))) {
    alert("erreur");
    return false;
  }

  if (idExp == "") {
    alert("erreur");
    return false;
  }

  if (Number(finition) < 1 || Number(finition) > 5)  {
    alert("erreur");
    return false;
  }

  if (!orig) {
    alert("erreur");
    return false;
  }

  if (!alpha2(commentaire) || commentaire.indexOf(" ") == -1) {
    alert("erreur");
    return false;
  }

  return true;
}
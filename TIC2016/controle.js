function annee() {
	let dt = new Date();
	document.getElementById('aaaa').value = dt.getFullYear();
}

function estBissextile(a) {
  return (a % 100 != 0 && a % 4 == 0) || (a % 400 == 0);
}

function nbreJours(m, a) {
  switch (m) {
      case 1: case 3: case 5: case 7: case 8: case 10: case 12:
          return 31;
      case 4: case 6: case 9: case 11:
          return 30;
      case 2:
          if (estBissextile(a)) {
              return 29;
          }
          return 28;
  }
  return 0;
}

// format date : jj/mm/aaaa
//               0123456789
function estDate(jj, mm, aaaa) {
  if (aaaa.length != 4 || isNaN(jj) || isNaN(mm) || Math.trunc(jj) != jj || Math.trunc(mm) != mm || mm < 1 || mm > 12 || jj < 1 || jj > 31) {
      return false;
  }

  for (let i = 0; i < aaaa.length; i++) {
      if (aaaa[i] < '0' || aaaa[i] > '9') {
          return false;
      }
  }

  aaaa = Number(aaaa);
  if (aaaa < 1) {
      return false;
  }

  let nbj = nbreJours(mm, aaaa);
  if (jj > nbj) {
      return false;
  }

  return true;
}

function verif() {
  let idpiece = document.getElementById('idpiece').value;
  let idsalle = document.getElementById('idsalle').value;
  let jj = Number(document.getElementById('jj').value);
  let mm = Number(document.getElementById('mm').value);
  let aaaa = document.getElementById('aaaa').value;

	if (idpiece == '') {
		alert("Sélectionner une pièce!");
		return false;
  }
  
	if (idsalle == '') {
		alert("Sélectionner une Salle!");
		return false;
  }
  
	if (!estDate(jj, mm, aaaa)) {
		alert("Date incorrecte!");
		return false;
  }
  
	return  true;
}




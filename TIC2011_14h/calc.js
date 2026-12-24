function calc_factprem() {
  let n = Number(document.getElementById('n').value);
  if (isNaN(n) || n <= 1 || Math.trunc(n) != n) {
    alert("Veuillez saisir un entier > 1!");
    return;
  }
  let facteurs = factprem(n);
  let resultat = '';
  for (let i = 0; i < facteurs.length; i++) {
    if (i > 0) resultat += 'x';
    resultat += facteurs[i];
  }
  document.getElementById('res').value = resultat;
}

function factprem(n) {
  let f = 2;
  let sqrt_n = Math.sqrt(n) + 1;
  let fp = [];
  while (n != 1) {
    if (n % f == 0) {
      fp[fp.length] = f;
      n /= f;
    } else if (f == 2) {
      f++;
    } else if (f <= sqrt_n) {
      f += 2;
    } else {
      f = n;
    }
  }
  return fp;
}


function calc_nbrespremiers(mini, maxi) {
  let b_inf = Number(document.getElementById('b_inf').value);
  let b_sup = Number(document.getElementById('b_sup').value);
  if (isNaN(b_inf) || isNaN(b_sup) || Math.trunc(b_inf) != b_inf || Math.trunc(b_sup) != b_sup || b_sup <= b_inf || b_inf < mini || b_sup > maxi) {
    alert("Saisie non valide!");
    return;
  }
  document.getElementById('res').value = nbres_premiers(b_inf, b_sup);
}

function est_premier(n) {
  if (n < 2) return false;
  if (n == 2 || n == 3) return true;
  if (n % 2 == 0) return false;
  if (n % 3 == 0) return false;
  let p = 5;
  let sqrt_n = Math.sqrt(n) + 1;
  while (p <= sqrt_n) {
    if (n % p == 0) {
      return false;
    }
    p += 2;
  }
  return true;
}

function nbres_premiers(b_inf, b_sup) {
  let res = "Dans l'intervalle [" + b_inf + ", " + b_sup + "] :\n";
  for (let i = b_inf; i <= b_sup; i++) {
    if (est_premier(i)) {
      res += i + ' est premier\n';
    }
  }
  return res;
}
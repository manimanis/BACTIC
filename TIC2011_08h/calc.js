function calc_sommediv() {
  let n = Number(document.getElementById('n').value);
  if (isNaN(n) || n <= 1) {
    alert("Veuillez saisir un entier > 1!");
    return;
  }
  document.getElementById('res').value = sommediv(n);
}

function sommediv(n) {
  let s = 1;
  for (let i = 2; i <= Math.sqrt(n); i++) {
    if (n % i == 0) {
      s += (i + n / i);
    }
  }
  return s;
}


function calc_nbresamis(mini, maxi) {
  let b_inf = Number(document.getElementById('b_inf').value);
  let b_sup = Number(document.getElementById('b_sup').value);
  if (isNaN(b_inf) || isNaN(b_sup) || b_sup <= b_inf || b_inf < mini || b_sup > maxi) {
    alert("Saisie non valide!");
    return;
  }
  document.getElementById('res').value = nbres_amis(b_inf, b_sup);
}

function nbres_amis(b_inf, b_sup) {
  let res = '';
  for (let i = b_inf; i <= b_sup; i++) {
    let j = sommediv(i);
    let k = sommediv(j);
    if (k == i && i != j) {
      res += '(' + i + ', ' + j + ')\n';
    }
  }
  return res;
}
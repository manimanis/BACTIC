function calc_ppcm() {
  let n = Number(document.getElementById('n').value);
  let m = Number(document.getElementById('m').value);
  if (isNaN(n) || isNaN(m) || Math.trunc(n) != n || Math.trunc(m) != m || n < m || m <= 1) {
    alert("Veuillez saisir deux entiers n et m (1 < m <= N)!");
    return;
  }
  document.getElementById('res').value = ppcm(n, m);
}

function ppcm(a, b) {
  let p = a;
  while (p % b != 0) {
    p += a;
  }
  return p;
}


function calc_primalite() {
  let n = Number(document.getElementById('n').value);
  let m = Number(document.getElementById('m').value);
  if (isNaN(n) || isNaN(m) || Math.trunc(n) != n || Math.trunc(m) != m || n < m || m <= 1) {
    alert("Veuillez saisir deux entiers n et m (1 < m <= N)!");
    return;
  }
  let prim = 'Les deux entiers ne sont pas premiers entre eux!';
  if (primalite(n, m)) {
    prim = 'Les deux entiers sont premiers entre eux!';
  }
  document.getElementById('res').value = prim;
}

function primalite(a, b) {
  return ppcm(a, b) == (a * b);
}
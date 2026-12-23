function verif() {
  var ex = document.getElementById('ex').value;

  if (ex.length == 0) {
    alert('Sélectionner un exercice!');
    return false;
  }

  return true;
}
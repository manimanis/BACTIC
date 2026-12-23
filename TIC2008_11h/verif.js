function verif() {
  let nom_prenom = document.getElementById('nom_prenom').value;
  let produit = document.getElementById('produit').value;
  let qte = Number(document.getElementById('qte').value);

  if (nom_prenom.length == 0) {
    alert('Indiquer votre nom et prénom!');
    return false;
  }

  if (produit.length == 0) {
    alert('Sélectionner un produit!');
    return false;
  }

  if (isNaN(qte) || qte <= 0) {
    alert('Indiquer la quantité à acheter!');
    return false;
  }

  return true;
}
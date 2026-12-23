function ok() {
    let nom = document.getElementById('nom').value;
    let prenom = document.getElementById('prenom').value;
    let age = Number(document.getElementById('age').value);
    let pays = document.getElementById('pays').value;
    let impressions = document.getElementById('impressions').value;

    if (nom.length == 0) {
        alert('Indiquer votre nom!');
        return false;
    }

    if (prenom.length == 0) {
        alert('Indiquer votre prénom!');
        return false;
    }

    if (isNaN(age) || age < 5 || age > 100) {
        alert('Indiquer votre age compris entre 5 et 100!');
        return false;
    }

    if (pays.length == 0) {
        alert('Indiquer votre pays!');
        return false;
    }

    alert('Merci pour votre visite!');
    return false;
}

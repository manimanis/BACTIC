function estNumerique(ch) {
    for (let i = 0; i < ch.length; i++) {
        let c = ch.substring(i, i + 1);
        let v = (c >= '0' && c <= '9');
        if (!v) return false;
    }
    return true;
}

function estCIN(ch) {
    return ch.length == 8 && estNumerique(ch) && (ch.substring(0, 0 + 1) == '0' || ch.substring(0, 0 + 1) == '1');
}

function checkedRadio(radio) {
    for (let i = 0; i < radio.length; i++) {
        if (radio[i].checked) {
            return radio[i].value;
        }
    }
    return '';
}

function verifier() {
    let matricule = document.getElementById('matricule').value;
    let ncin = document.getElementById('ncin').value;
    let nom = document.getElementById('nom').value;
    let prenom = document.getElementById('prenom').value;
    let etatcivil = checkedRadio(document.getElementsByName('etatcivil'));
    let nbrenfant = document.getElementById('nbrenfant').value;
    let typeassurance = document.getElementById('typeassurance').value;

    if (matricule.length != 10 || !estNumerique(matricule)) {
        alert('Entrer un matricule de 10 chiffres!');
        return false;
    }

    if (!estCIN(ncin)) {
        alert('Entrer un numéro CIN composé de 8 chiffres commençant par 0 ou 1!');
        return false;
    }

    if (nom.length == 0) {
        alert('Entrer un nom!');
        return false;
    }

    if (prenom.length == 0) {
        alert('Entrer un prénom!');
        return false;
    }

    if (etatcivil == '') {
        alert('Indiquer l\'état civil!');
        return false;
    }

    if ((etatcivil == 'C' && nbrenfant != 0) || nbrenfant < 0) {
        alert('Nombre d\'enfants incorrect!');
        return false;
    }

    if (typeassurance == '') {
        alert('Indiquer le type d\'assurance!');
        return false;
    }

    return true;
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
function estDate(ch) {
    if (ch.length != 10) {
        return false;
    }
    let p1 = ch.indexOf('/');
    let p2 = ch.lastIndexOf('/');
    if (p1 != 2 || p2 != 5) {
        return false;
    }

    let jj = Number(ch.substring(0, 2));
    let mm = Number(ch.substring(3, 5));
    let aaaa = Number(ch.substring(6));
    if (isNaN(jj) || isNaN(mm) || isNaN(aaaa) || mm < 1 || mm > 12 || jj < 1 || jj > 31) {
        return false;
    }

    let nbj = nbreJours(mm, aaaa);
    if (jj > nbj) {
        return false;
    }

    return true;
}

function valider() {
    let matricule = document.getElementById('matricule').value;
    let datesoin = document.getElementById('datesoin').value;
    let montantsoin = document.getElementById('montantsoin').value;

    if (matricule.length != 10 || !estNumerique(matricule)) {
        alert('Entrer un matricule de 10 chiffres!');
        return false;
    }

    if (!estDate(datesoin)) {
        alert('Entrer une date de soins valide!');
        return false;
    }

    if (isNaN(montantsoin) || montantsoin <= 0) {
        alert('Entrer un montant de soins strictement positif!');
        return false;
    }

    return true;
}

function tester() {
    let matricule = document.getElementById('matricule').value;

    if (matricule.length != 10 || !estNumerique(matricule)) {
        alert('Entrer un matricule de 10 chiffres!');
        return false;
    }

    return true;
}
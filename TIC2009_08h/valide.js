function estCIN(ch) {
    if (ch.length != 8) {
        return false;
    }
    for (let i = 0; i < ch.length; i++) {
        if (ch.charAt(i) < '0' || ch.charAt(i) > '9') {
            return false;
        }
    }
    return true;
}

function selectedRadio(radio) {
    for (let i = 0; i < radio.length; i++) {
        if (radio[i].checked) {
            return radio[i].value;
        }
    }
    return '';
}

function valide() {
    let cin = document.getElementById('cin').value;
    let nom = document.getElementById('nom').value;
    let prenom = document.getElementById('prenom').value;

    let ex2 = selectedRadio(document.getElementsByName('ex2'));
    let ex3_1 = document.getElementById('ex3_1').value;
    let ex3_2 = document.getElementById('ex3_2').value;
    let ex3_4 = document.getElementById('ex3_4').value;

    if (!estCIN(cin)) {
        alert('Entrer un CIN valide composé de 8 chiffres!');
        return false;
    }

    if (nom.length == 0 || prenom.length == 0) {
        alert('Indiquer votre nom et votre prénom!');
        return false;
    }

    if (ex2 == '' || ex3_1.length == 0 || ex3_2.length == 0 || ex3_4.length == 0) {
        alert('Veuillez répondre aux questions du test!');
        return false;
    }

    return true;
}
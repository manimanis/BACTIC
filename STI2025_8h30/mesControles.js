function alpha(ch) {
    let cp = 0;
    ch = ch.toUpperCase();
    let valid = true;
    do {
        if ((ch[cp] >= "A" && ch[cp] <= "Z") || ch[cp] == " ") {
            cp = cp + 1;
        } else {
            valid = false;
        }
    } while (valid == true && cp < ch.length);
    return valid;
}

function verif1() {
    let idUtil = document.getElementById("idUtil").value.trim();
    let nomPrenom = document.getElementById("nomPrenom").value.trim();

    if (idUtil.length !== 4 || idUtil[0] !== "U") {
        alert("L'identifiant doit être de longueur 4 et commencer par la lettre 'U'.");
        return false;
    }

    for (let i = 1; i < 4; i++) {
        if (idUtil[i] < "0" || idUtil[i] > "9") {
            alert("L'identifiant doit commencer par 'U' suivi de 3 chiffres.");
            return false;
        }
    }

    if (nomPrenom.length < 5 || nomPrenom.length > 50 || !alpha(nomPrenom)) {
        alert("Le nom et prénom doit contenir uniquement des lettres et des espaces (5 à 50 caractères).");
        return false;
    }

    return true;
}

function verif2() {
    let doc = document.getElementById("doc").value;
    let ecriture = document.getElementById("ecriture").checked;
    let lecture = document.getElementById("lecture").checked;
    let impression = document.getElementById("impression").checked;

    if (doc === "") {
        alert("Veuillez sélectionner un document.");
        return false;
    }

    if (!ecriture && !lecture && !impression) {
        alert("Veuillez sélectionner au moins un droit d'accès.");
        return false;
    }

    return true;
}

function choix1() {
    if (document.getElementById("ecriture").checked) {
        document.getElementById("lecture").checked = true;
    }
}

function choix2() {
    if (!document.getElementById("lecture").checked) {
        document.getElementById("ecriture").checked = false;
        document.getElementById("impression").checked = false;
    }
}

function choix3() {
    if (document.getElementById("impression").checked) {
        document.getElementById("lecture").checked = true;
    }
}

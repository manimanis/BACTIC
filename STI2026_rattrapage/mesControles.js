function estLettre(c) {
    return (c >= "A" && c <= "Z") || (c >= "a" && c <= "z");
}

function estChiffre(c) {
    return c >= "0" && c <= "9";
}

function estNomValide(ch) {
    if (ch.length < 3) {
        return false;
    }
    for (let i = 0; i < ch.length; i++) {
        let c = ch[i];
        if (!estLettre(c) && !estChiffre(c) && c !== " " && c !== "." && c !== "-") {
            return false;
        }
    }
    return true;
}

function initialiser() {
    let d = new Date();
    let annee = d.getFullYear();
    let mois = d.getMonth() + 1;
    let jour = d.getDate();
    if (mois < 10) {
        mois = "0" + mois;
    }
    if (jour < 10) {
        jour = "0" + jour;
    }
    document.getElementById("dateVer").value = annee + "-" + mois + "-" + jour;
}

function controle1() {
    let idMod = document.getElementById("idMod").value;
    let nomMod = document.getElementById("nomMod").value;
    let idType = document.getElementById("idType").value;
    let libVer = document.getElementById("libVer").value;

    if (idMod.length === 0 || idMod.length > 5) {
        alert("L'identifiant du modèle doit contenir entre 1 et 5 caractères.");
        return false;
    }

    let toutLettres = true;
    let toutChiffres = true;
    for (let i = 0; i < idMod.length; i++) {
        if (!estLettre(idMod[i])) {
            toutLettres = false;
        }
        if (!estChiffre(idMod[i])) {
            toutChiffres = false;
        }
    }
    if (!toutLettres && !toutChiffres) {
        alert("L'identifiant du modèle doit contenir uniquement des lettres ou uniquement des chiffres.");
        return false;
    }

    if (!estNomValide(nomMod)) {
        alert("Le nom du modèle doit contenir au moins 3 caractères valides (lettres, chiffres, espace, '.', '-').");
        return false;
    }

    if (idType === "") {
        alert("Veuillez sélectionner un type de modèle.");
        return false;
    }

    if (!estNomValide(libVer)) {
        alert("Le libellé de la version doit contenir au moins 3 caractères valides (lettres, chiffres, espace, '.', '-').");
        return false;
    }

    return true;
}

function controle2() {
    let libVer = document.getElementById("libVer").value;
    let idSec = document.getElementById("idSec").value;
    let latF = document.getElementById("latF").checked;
    let latM = document.getElementById("latM").checked;
    let latE = document.getElementById("latE").checked;

    if (!estNomValide(libVer)) {
        alert("Le libellé de la version doit contenir au moins 3 caractères valides (lettres, chiffres, espace, '.', '-').");
        return false;
    }

    if (idSec === "") {
        alert("Veuillez sélectionner un secteur d'exploitation.");
        return false;
    }

    if (!latF && !latM && !latE) {
        alert("Veuillez sélectionner une latence.");
        return false;
    }

    return true;
}

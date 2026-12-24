function verifCin(cin) {
    if (cin.length !== 8) {
        alert("Le numéro de la CIN doit être composé de 8 chiffres.");
        return false;
    }

    if (cin[0] !== "0" && cin[0] !== "1") {
        alert("Le premier chiffre de la CIN doit être 0 ou 1.");
        return false;
    }

    for (let i = 0; i < cin.length; i++) {
        if (cin[i] < "0" || cin[i] > "9") {
            alert("Le numéro de la CIN ne doit contenir que des chiffres.");
            return false;
        }
    }

    return true;
}

function verifAjout() {
    let cin = document.getElementById("cin").value.trim();
    if (!verifCin(cin)) {
        document.getElementById("cin").focus();
        return false;
    }

    let selectTitre = document.getElementById("code");
    if (selectTitre.selectedIndex === 0) {
        alert("Veuillez choisir un titre de revue.");
        selectTitre.focus();
        return false;
    }

    let d3 = document.getElementById("duree3").checked;
    let d6 = document.getElementById("duree6").checked;
    let d12 = document.getElementById("duree12").checked;
    if (!d3 && !d6 && !d12) {
        alert("Veuillez sélectionner une durée d'abonnement.");
        return false;
    }

    return true;
}

function verifModif() {
    let cin = document.getElementById("cin").value.trim();
    if (!verifCin(cin)) {
        document.getElementById("cin").focus();
        return false;
    }

    let adresse = document.getElementById("adresse").value.trim();
    if (adresse === "") {
        alert("Veuillez saisir la nouvelle adresse.");
        document.getElementById("adresse").focus();
        return false;
    }

    if (adresse.length > 50) {
        alert("L'adresse ne doit pas dépasser 50 caractères.");
        document.getElementById("adresse").focus();
        return false;
    }

    return true;
}

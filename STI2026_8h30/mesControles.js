/* la fonction "nettoyage" permet d'effacer les espaces de début et de fin
ainsi que les espaces superflus de la chaîne ch */
function nettoyage(ch) {
    ch = ch.trim();
    while (ch.indexOf("  ") != -1) {
        ch = ch.replace("  ", " "); /* remplacer deux espaces par une seule espace */
    }
    return ch;
}

function estAlphaEspace(ch) {
    let maj = ch.toUpperCase();
    for (let i = 0; i < maj.length; i++) {
        if (!((maj[i] >= "A" && maj[i] <= "Z") || maj[i] === " ")) {
            return false;
        }
    }
    return true;
}

function verifIdBij(ch) {
    if (ch.length !== 5) {
        return false;
    }
    let maj = ch.toUpperCase();
    if (maj[0] < "A" || maj[0] > "Z" || maj[1] < "A" || maj[1] > "Z") {
        return false;
    }
    for (let i = 2; i < 5; i++) {
        if (maj[i] < "0" || maj[i] > "9") {
            return false;
        }
    }
    return true;
}

function valide1() {
    let idBij = document.getElementById("idBij").value.trim();
    let prixEl = document.getElementById("prix");
    let prixVal = Number(prixEl.value);
    let c1 = document.getElementById("c1").checked;
    let c2 = document.getElementById("c2").checked;
    let c3 = document.getElementById("c3").checked;

    if (!verifIdBij(idBij)) {
        alert("L'identifiant du bijou doit comporter 2 lettres alphabétiques suivies de 3 chiffres.");
        return false;
    }

    if (prixEl.value.trim() === "" || isNaN(prixVal) || prixVal < 100) {
        prixEl.style.backgroundColor = "red";
        alert("Le prix de vente doit être supérieur ou égal à 100.");
        return false;
    } else {
        prixEl.style.backgroundColor = "";
    }

    if (!c1 && !c2 && !c3) {
        alert("Veuillez sélectionner au moins un métal pour la composition.");
        return false;
    }

    return true;
}

function valide2() {
    let idBij = document.getElementById("idBij").value.trim();
    let expert = document.getElementById("idExp").value;
    let finitionStr = document.getElementById("finition").value.trim();
    let finition = Number(finitionStr);
    let origO = document.getElementById("origO").checked;
    let origN = document.getElementById("origN").checked;
    let commentaire = nettoyage(document.getElementById("commentaire").value);

    if (!verifIdBij(idBij)) {
        alert("L'identifiant du bijou doit comporter 2 lettres alphabétiques suivies de 3 chiffres.");
        return false;
    }

    if (expert === "") {
        alert("Veuillez sélectionner un expert.");
        return false;
    }

    if (finitionStr === "" || isNaN(finition) || !Number.isInteger(finition) || finition < 1 || finition > 5) {
        alert("La note de finition doit être un entier compris entre 1 et 5.");
        return false;
    }

    if (!origO && !origN) {
        alert("Veuillez indiquer l'originalité du bijou.");
        return false;
    }

    if (commentaire === "" || commentaire.indexOf(" ") === -1 || !estAlphaEspace(commentaire)) {
        alert("Le commentaire doit comporter au moins deux mots alphabétiques séparés par un espace.");
        return false;
    }

    document.getElementById("commentaire").value = commentaire;
    return true;
}

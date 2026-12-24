function estLettre(c) {
    return (c >= "A" && c <= "Z") || (c >= "a" && c <= "z");
}

function estChiffre(c) {
    return c >= "0" && c <= "9";
}

function dateSystemeISO() {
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
    return annee + "-" + mois + "-" + jour;
}

function verif1() {
    let des = document.getElementById("des").value;
    let dd = document.getElementById("DD").value;
    let df = document.getElementById("DF").value;

    if (des === "") {
        alert("Veuillez sélectionner une destination.");
        return false;
    }

    let aujourdHui = dateSystemeISO();
    if (dd === "" || dd <= aujourdHui) {
        alert("La Date 1 doit être strictement supérieure à la date système.");
        return false;
    }

    if (df === "" || df <= dd) {
        alert("La Date 2 doit être strictement supérieure à la Date 1.");
        return false;
    }

    return true;
}

function nombres() {
    let nb = document.getElementById("nbPlace").value;
    document.getElementById("nb").value = nb + "/10";
}

function verif2() {
    let passeport = document.getElementById("typePasseport").checked;
    let cin = document.getElementById("typeCIN").checked;
    let idCl = document.getElementById("idCl").value;
    let nomCl = document.getElementById("nomCl").value;

    if (!passeport && !cin) {
        alert("Veuillez sélectionner un type d'identifiant.");
        return false;
    }

    if (passeport) {
        if (idCl.length !== 10 || !estLettre(idCl[0])) {
            alert("Le passeport doit contenir une lettre suivie de 9 chiffres.");
            return false;
        }
        for (let i = 1; i < idCl.length; i++) {
            if (!estChiffre(idCl[i])) {
                alert("Le passeport doit contenir une lettre suivie de 9 chiffres.");
                return false;
            }
        }
    } else if (cin) {
        if (idCl.length !== 8) {
            alert("Le CIN doit contenir exactement 8 chiffres.");
            return false;
        }
        for (let i = 0; i < idCl.length; i++) {
            if (!estChiffre(idCl[i])) {
                alert("Le CIN doit contenir exactement 8 chiffres.");
                return false;
            }
        }
    }

    let nbLettres = 0;
    for (let i = 0; i < nomCl.length; i++) {
        if (estLettre(nomCl[i])) {
            nbLettres++;
        } else if (nomCl[i] !== " ") {
            alert("Le nom et prénom doivent contenir uniquement des lettres et des espaces.");
            return false;
        }
    }
    if (nbLettres < 7) {
        alert("Le nom et prénom doivent comporter au moins 7 lettres.");
        return false;
    }

    return true;
}

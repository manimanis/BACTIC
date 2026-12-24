function piedpage() {
    let d = new Date();
    let pied = document.getElementById("pied");
    if (pied) {
        pied.textContent = "ATC - " + d.getFullYear();
    }
}

function moyenne() {
    let origStr = document.getElementById("orig").value.trim();
    let presStr = document.getElementById("pres").value.trim();
    let goutStr = document.getElementById("gout").value.trim();

    if (origStr !== "" && presStr !== "" && goutStr !== "") {
        let orig = Number(origStr);
        let pres = Number(presStr);
        let gout = Number(goutStr);

        if (
            !isNaN(orig) && orig >= 0 && orig <= 20 &&
            !isNaN(pres) && pres >= 0 && pres <= 20 &&
            !isNaN(gout) && gout >= 0 && gout <= 20
        ) {
            let moy = (orig + pres + gout) / 3;
            document.getElementById("note").textContent = " " + moy.toFixed(2) + " ";
            return;
        }
    }
    document.getElementById("note").textContent = " 0 ";
}

function validation() {
    let cin = document.getElementById("cinChef").value.trim();

    if (cin.length !== 8) {
        alert("Le numéro CIN du chef doit être composé de 8 chiffres.");
        return false;
    }

    for (let i = 0; i < cin.length; i++) {
        if (cin[i] < "0" || cin[i] > "9") {
            alert("Le numéro CIN du chef doit être composé uniquement de chiffres.");
            return false;
        }
    }

    let idDeg = document.getElementById("idDeg").value;
    if (idDeg === "") {
        alert("Veuillez choisir un dégustateur.");
        return false;
    }

    let orig = Number(document.getElementById("orig").value);
    let pres = Number(document.getElementById("pres").value);
    let gout = Number(document.getElementById("gout").value);
    if (
        isNaN(orig) || orig < 0 || orig > 20 ||
        isNaN(pres) || pres < 0 || pres > 20 ||
        isNaN(gout) || gout < 0 || gout > 20
    ) {
        alert("Les notes doivent être comprises entre 0 et 20.");
        return false;
    }

    return true;
}

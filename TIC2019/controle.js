function email_valide(ch) {
    if (ch.length == 0 || ch.length > 50) {
        return false;
    }
    let iat = ch.indexOf('@');
    let ipt = ch.lastIndexOf('.');

    if (iat == -1 || ipt == -1 || ipt < iat) {
        return false;
    }

    let ch1 = ch.substring(0, iat),
        ch2 = ch.substring(iat+1, ipt),
        ch3 = ch.substring(ipt+1);
    if (ch1.length < 3 || !est_alphanum(ch1) ||
        ch2.length < 3 || !est_alphanum(ch2) ||
        ch3.length < 2 || ch3.length > 4 || !est_alpha(ch3)) {
        return false;
    }

    return true;
}

function est_alpha(ch) {
    if (ch.length == 0) {
        return false;
    }
    for (let i = 0; i < ch.length; i++) {
        let c = ch[i];
        let v = (c >= 'A' && c <= 'Z') ||
                (c >= 'a' && c <= 'z');
        if (!v) return false;
    }
    return true;
}

function est_alphanum(ch) {
    if (ch.length == 0) {
        return false;
    }
    for (let i = 0; i < ch.length; i++) {
        let c = ch[i];
        let v = (c >= 'A' && c <= 'Z') ||
                (c >= 'a' && c <= 'z') ||
                (c >= '0' && c <= '9');
        if (!v) return false;
    }
    return true;
}

function mdp_valide(ch) {
    if (ch.length != 6) {
        return false;
    }

    let cmaj = 0, cmin = 0, cchi = 0;
    for (let i = 0; i < ch.length; i++) {
        let c = ch[i];
        if (c >= 'A' && c <= 'Z') cmaj++;
        if (c >= 'a' && c <= 'z') cmin++;
        if (c >= '0' && c <= '9') cchi++;
        if (cmaj > 0 && cmin > 0 && cchi > 0) {
            return true;
        }
    }

    return false;
}

function test() {
    let mail = document.getElementById('mail').value;
    let mdp = document.getElementById('mdp').value;
    let genre = document.getElementById('genre').value;
    let q1 = document.getElementsByName('q1');
    let q2 = document.getElementsByName('q2');
    let q3 = document.getElementsByName('q3');
    let r1 = '', r2 = '', r3 = '';

    if (!email_valide(mail)) {
        alert("Email invalide!");
        return false;
    }

    if (!mdp_valide(mdp)) {
        alert("Le mot de passe doit être composé de 6 caractères dont au moins une majuscule, une minuscule et un chiffre!");
        return false;
    }

    if (genre == '0') {
        alert("Veuillez sélectionner votre genre!");
        return false;
    }

    for (let i = 0; i < q1.length; i++) {
        if (q1[i].checked) {
            r1 = q1[i].value;
            break;
        }
    }

    for (let i = 0; i < q2.length; i++) {
        if (q2[i].checked) {
            r2 = q2[i].value;
            break;
        }
    }

    for (let i = 0; i < q3.length; i++) {
        if (q3[i].checked) {
            r3 = q3[i].value;
            break;
        }
    }

    if (r1 == '' || r2 == '' || r3 == '') {
        alert("Veuillez répondre aux questions!");
        return false;
    }

    return true;
}

function test2() {
    let nums = document.getElementById('nums').value;

    if (nums == '0') {
        alert("Veuillez sélectionner un thème!");
        return false;
    }

    return true;
}
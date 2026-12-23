function estAlpha(str) {
    var i;
    for (i = 0; i < str.length; i++) {
        var c, v;
        c = str.substring(i, i + 1);
        v = (c >= 'a') && (c <= 'z') ||
            (c >= 'A') && (c <= 'Z') ||
            (c == ' ');
        if (!v) return false;
    }
    return true;
}

function espaces(ch) {
    var ch1 = '', 
        i = 0;
        
    do {
        // Sauter tous les espaces
        while (i < ch.length && 
               ch.substring(i, i + 1) == ' ') i++;

        // Nouveau mot ?
        if (i < ch.length) {
            // Précéder le mot par un espace
            // s'il n'est pas le premier
            if (ch1 != '') {
                ch1 += ' ';
            }
            
            // Mettre le premier caractère du mot en majuscules
            // puis passer au caractère suivant
            ch1 += ch.substring(i, i + 1).toUpperCase();
            i++;

            // Ajouter les autres caractères du mot
            while (i < ch.length && 
                   ch.substring(i, i + 1) != ' ') {
                ch1 += ch.substring(i, i + 1);
                i++;
            }
        }
    } while (i < ch.length);
    
    return ch1;
}

function verif() {
    var cin = document.getElementById('cin').value;
    var nom = document.getElementById('nom').value;
    var prenom = document.getElementById('prenom').value;
    var tel = document.getElementById('tel').value;
    var article = document.getElementById('article').selectedIndex;
    var prix_propose = parseInt(document.getElementById('prix_propose').value);
    
    if (cin.length != 8 || isNaN(cin) || 
        (cin.substring(0, 0 + 1) != '0' && cin.substring(0, 0 + 1) != '1')) {
        alert("CIN est un nombre de 8 chiffres commençant par 0 ou 1");
        return false;
    }
   
    if (nom.length < 3 || nom.length > 30 || !estAlpha(nom)) {
        alert("Le nom doit être composé de lettres et d'espaces (entre 3 et 30 caractères)");
        return false;
    }
    
    if (prenom.length < 3 || prenom.length > 30 || !estAlpha(prenom)) {
        alert("Le prénom doit être composé de lettres et d'espaces (entre 3 et 30 caractères)");
        return false;
    }
    
    if (tel.length != 8 || isNaN(tel) || tel.substring(0, 0 + 1) == '0') {
        alert("Téléphone est un nombre de 8 chiffres ne commençant pas par 0");
        return false;
    }
    
    if (article == 0) {
        alert("Sélectionner un article");
        return false;
    }
    
    if (isNaN(prix_propose) || prix_propose <= 0) {
        alert("Le prix prosposé doit être un entier strictement positif");
        return false;
    }
    
    return true;
}
// Initialisation des variables
var heure = 0;
var min = 0;
var sec = 0;
var mili = 0;
var timer; // Variable pour stocker la référence du timer

// Affichage initial du chronomètre
document.getElementById('time').innerHTML = "00 h : 00 min : 00 s . 00 ms";

function temps() {
    mili++;
    if (mili > 99 )
    {
        mili = 0;
        sec++;
    }
    if (sec > 59)
    {
        min++;
        sec = 0;
    }
    if (min > 59)
    {
        heure++;
        min=0;
    }
    
    // Affichage
    document.getElementById("time").innerHTML = heure + " h : " + min + " min : " + sec + " s . "  + mili + " ms";
}

// Fonction chronomètre
function chrono() {
    timer = setInterval(temps, 10);
}

// Activation et désactivation des boutons
function debut() {
    document.parametre.lance.disabled = true;
    document.parametre.pause.disabled = false;
    document.parametre.zero.disabled = false;
    chrono(); // Commence le chronomètre
}

function stop() {
    const tempsString = heure + ":" + min + ":" + sec + "." + mili;
    clearInterval(timer);
    document.getElementById("timehidden").value = tempsString;
    document.parametre.lance.disabled = false;
    document.parametre.pause.disabled = true;
    document.parametre.zero.disabled = false;
}

function r() { // Remettre à zéro
    clearInterval(timer);
    document.parametre.lance.disabled = false;
    document.parametre.pause.disabled = true;
    document.parametre.zero.disabled = true;

    // Réinitialiser toutes les variables
    heure = 0;
    min = 0;
    sec = 0;
    mili = 0;

    document.getElementById("time").innerHTML = "00 h : 00 min : 00 s . 00 ms";
}
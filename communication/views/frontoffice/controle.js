function validerFormulaire() {
  var ok = true;

  // --- ID Membre ---
  var id = document.getElementById("id_membre").value;
  var idsUtilises = ["ABC123", "XYZ789"]; 
  if (id == "") {
    alert("ID Membre obligatoire");
    ok = false;
  } else {
    var valide = true;
    for (var i=0; i<id.length; i++) {
      var c = id.charAt(i);
      if (!((c >= 'A' && c <= 'Z') || (c >= 'a' && c <= 'z') || (c >= '0' && c <= '9'))) {
        valide = false;
      }
    }
    if (!valide) {
      alert("ID Membre doit contenir lettres et chiffres uniquement");
      ok = false;
    }
    for (var j=0; j<idsUtilises.length; j++) {
      if (id == idsUtilises[j]) {
        alert("ID Membre déjà utilisé");
        ok = false;
      }
    }
  }

  // --- Nom ---
  var nom = document.getElementById("nom").value;
  if (nom == "") {
    alert("Nom obligatoire");
    ok = false;
  } else {
    var c = nom.charAt(0);
    if (!(c >= 'A' && c <= 'Z')) {
      alert("Nom doit commencer par une majuscule");
      ok = false;
    }
  }

  // --- Prénom ---
  var prenom = document.getElementById("prenom").value;
  if (prenom == "") {
    alert("Prénom obligatoire");
    ok = false;
  } else {
    var c = prenom.charAt(0);
    if (!(c >= 'A' && c <= 'Z')) {
      alert("Prénom doit commencer par une majuscule");
      ok = false;
    }
  }

  // --- Email ---
  var email = document.getElementById("email").value;
  if (email == "") {
    alert("Email obligatoire");
    ok = false;
  } else {
    var atPos = -1;
    var dotPos = -1;
    for (var i=0; i<email.length; i++) {
      if (email.charAt(i) == '@') atPos = i;
      if (email.charAt(i) == '.') dotPos = i;
    }
    if (atPos < 1 || dotPos < atPos+2 || dotPos == email.length-1) {
      alert("Email invalide. Exemple: exemple@domaine.com");
      ok = false;
    }
  }

  // --- Mot de passe ---
  var password = document.getElementById("password").value;
  if (password == "") {
    alert("Mot de passe obligatoire");
    ok = false;
  } else {
    var c1 = password.charAt(0);
    var cLast = password.charAt(password.length-1);
    var contientLettre = false;
    var contientChiffre = false;
    for (var i=0; i<password.length; i++) {
      var cc = password.charAt(i);
      if ((cc >= 'A' && cc <= 'Z') || (cc >= 'a' && cc <= 'z')) contientLettre = true;
      if (cc >= '0' && cc <= '9') contientChiffre = true;
    }
    if (!(c1 >= 'A' && c1 <= 'Z') || !contientLettre || !contientChiffre || !((cLast >= 'A' && cLast <= 'Z') || (cLast >= 'a' && cLast <= 'z') || (cLast >= '0' && cLast <= '9'))) {
      alert("Mot de passe invalide. Doit commencer par une majuscule, contenir lettres et chiffres, et finir par lettre ou chiffre");
      ok = false;
    }
  }

  // --- Téléphone ---
  var tel = document.getElementById("tel").value;
  if (tel.length != 8) {
    alert("Téléphone doit contenir exactement 8 chiffres");
    ok = false;
  } else {
    for (var i=0; i<8; i++) {
      var cc = tel.charAt(i);
      if (!(cc >= '0' && cc <= '9')) {
        alert("Téléphone invalide");
        ok = false;
      }
    }
  }

  // --- Date ---
  var dateInscription = document.getElementById("date").value;
  if (dateInscription == "") {
    alert("Date obligatoire");
    ok = false;
  }

  // --- Statut ---
  var statut = document.getElementById("statut").value;
  if (statut == "") {
    alert("Statut obligatoire");
    ok = false;
  }

  return ok; // false bloque l'envoi si une erreur

  
}


function validerlogin(){
var ok=true;
// --- Email ---
  var email = document.getElementById("email").value;
  if (email == "") {
    alert("Email obligatoire");
    ok = false;
  } else {
    var atPos = -1;
    var dotPos = -1;
    for (var i=0; i<email.length; i++) {
      if (email.charAt(i) == '@') atPos = i;
      if (email.charAt(i) == '.') dotPos = i;
    }
    if (atPos < 1 || dotPos < atPos+2 || dotPos == email.length-1) {
      alert("Email invalide. Exemple: exemple@domaine.com");
      ok = false;
    }
  }

  // --- Mot de passe ---
  var password = document.getElementById("password").value;
  if (password == "") {
    alert("Mot de passe obligatoire");
    ok = false;
  } else {
    var c1 = password.charAt(0);
    var cLast = password.charAt(password.length-1);
    var contientLettre = false;
    var contientChiffre = false;
    for (var i=0; i<password.length; i++) {
      var cc = password.charAt(i);
      if ((cc >= 'A' && cc <= 'Z') || (cc >= 'a' && cc <= 'z')) contientLettre = true;
      if (cc >= '0' && cc <= '9') contientChiffre = true;
    }
    if (!(c1 >= 'A' && c1 <= 'Z') || !contientLettre || !contientChiffre || !((cLast >= 'A' && cLast <= 'Z') || (cLast >= 'a' && cLast <= 'z') || (cLast >= '0' && cLast <= '9'))) {
      alert("Mot de passe invalide. Doit commencer par une majuscule, contenir lettres et chiffres, et finir par lettre ou chiffre");
      ok = false;
    }
  }


return ok;

}


function validerforgetpassword(){
 var ok=true;

  var email = document.getElementById("email").value;
  if (email == "") {
    alert("Email obligatoire");
    ok = false;
  } else {
    var atPos = -1;
    var dotPos = -1;
    for (var i=0; i<email.length; i++) {
      if (email.charAt(i) == '@') atPos = i;
      if (email.charAt(i) == '.') dotPos = i;
    }
    if (atPos < 1 || dotPos < atPos+2 || dotPos == email.length-1) {
      alert("Email invalide. Exemple: exemple@domaine.com");
      ok = false;
    }
  }

return ok;

}
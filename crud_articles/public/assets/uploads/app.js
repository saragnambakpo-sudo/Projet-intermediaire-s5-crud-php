// But : éviter un envoi vide (UX). La sécurité reste côté serveur.
document.addEventListener('DOMContentLoaded', () => {
const form = document.querySelector('form');
if(!form) return;
form.addEventListener('submit', (e) => {
const titre = form.querySelector('[name="titre"]');
const contenu = form.querySelector('[name="contenu"]');
if(titre && titre.value.trim().length < 3){
alert('Titre trop court (min 3).');
e.preventDefault();
return;
}
if(contenu && contenu.value.trim().length < 10){
    alert('Contenu trop court (min 10).');
e.preventDefault();
}
});
});
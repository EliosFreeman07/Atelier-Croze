document.addEventListener ('DOMContentLoaded', () => {
    const galerieVide = document.getElementById('galerieVide');
    const galerie = document.querySelector('.galerie-grid');

    if (galerie.children.length === 0) {
        galerieVide.style.display = 'block';
    } else {
        const figure = document.createElement('figure');
        const img = document.createElement('img');
        const figcaption = document.createElement('figcaption');
        const titre = document.createElement('h2');
        const prix = document.createElement('p');

        galerie.appendChild(figure);
        figure.appendChild(img);
        figure.appendChild(figcaption);

        figcaption.appendChild(titre);
        figcaption.appendChild(prix);

        figure.classList.add('galerie-card');
        figcaption.classList.add('galerie-info');
        prix.classList.add('prix');
        titre.classList.add('titre');
        }
});


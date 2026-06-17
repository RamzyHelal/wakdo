// borne wakdo - logique du front
// ramzi
//
// j'ai prefere du js classique ES5 avec var/function, ca m'evite les pieges
// avec le 'this' dans les classes pour un projet aussi simple

var DATA_CAT = 'data/categories.json';
var DATA_PROD = 'data/produits.json';

var rzCats = [];
var rzProd = {};
var rzPanier = [];
var rzMode = '';
var rzCatActive = 'menus';

var rzMenuEnCours = null;
var rzSelAccomp = null;
var rzSelBoisson = null;
var rzSelSauce = null;

document.addEventListener('DOMContentLoaded', function () {
    chargerTout();
});

function chargerTout() {
    fetch(DATA_CAT).then(function (r) { return r.json(); }).then(function (data) {
        rzCats = data;
        afficherNav();
    });
    fetch(DATA_PROD).then(function (r) { return r.json(); }).then(function (data) {
        rzProd = data;
        afficherProduits('menus');
    });
}

// === nav categories en haut ===

function afficherNav() {
    var nav = document.getElementById('banNav');
    nav.innerHTML = '';

    for (var i = 0; i < rzCats.length; i++) {
        var cat = rzCats[i];
        var bt = document.createElement('button');
        bt.className = 'ban-nav-bt' + (cat.title === 'menus' ? ' ban-nav-actif' : '');
        bt.innerHTML = '<img src="data/images' + cat.image + '" alt="" onerror="this.style.display=\'none\'">'
                     + '<span>' + premiereMaj(cat.title) + '</span>';
        (function (nomCat) {
            bt.addEventListener('click', function () {
                changerCat(nomCat, this);
            });
        })(cat.title);
        nav.appendChild(bt);
    }
}

function changerCat(nom, bt) {
    rzCatActive = nom;
    var tous = document.querySelectorAll('.ban-nav-bt');
    for (var i = 0; i < tous.length; i++) tous[i].classList.remove('ban-nav-actif');
    bt.classList.add('ban-nav-actif');
    afficherProduits(nom);
}

// === affichage des produits ===

function afficherProduits(cat) {
    var zone = document.getElementById('produits');
    var titre = document.getElementById('vueTitre');
    var compteur = document.getElementById('vueCompteur');

    titre.textContent = premiereMaj(cat);
    zone.innerHTML = '';

    var liste = rzProd[cat];
    if (!liste || liste.length === 0) {
        zone.innerHTML = '<p class="rien">Rien dans cette catégorie pour le moment.</p>';
        compteur.textContent = '0 produit';
        return;
    }

    compteur.textContent = liste.length + ' produit' + (liste.length > 1 ? 's' : '');

    for (var i = 0; i < liste.length; i++) {
        zone.appendChild(creerCarte(liste[i], cat));
    }
}

function creerCarte(produit, cat) {
    var div = document.createElement('div');
    div.className = 'card';
    var estMenu = (cat === 'menus');
    var libBouton = estMenu ? 'Composer' : 'Ajouter';

    div.innerHTML = '<div class="card-photo">'
                  +     '<img src="data/images' + produit.image + '" alt="' + produit.nom + '" onerror="this.src=\'data/images/placeholder.png\'">'
                  + '</div>'
                  + '<div class="card-info">'
                  +     '<p class="card-nom">' + produit.nom + '</p>'
                  +     '<p class="card-prix">' + produit.prix.toFixed(2) + ' €</p>'
                  +     '<button class="card-cta">' + libBouton + '</button>'
                  + '</div>';

    div.querySelector('.card-cta').addEventListener('click', function () {
        if (estMenu) {
            ouvrirComp(produit.id);
        } else {
            ajouterAuPanier(produit.id, cat);
        }
    });

    return div;
}

// === panier ===

function ajouterAuPanier(idProduit, cat) {
    var p = chercher(idProduit, cat);
    if (!p) return;

    var deja = null;
    for (var i = 0; i < rzPanier.length; i++) {
        var l = rzPanier[i];
        if (l.id === idProduit && l.categorie === cat && !l.detail) {
            deja = l;
            break;
        }
    }

    if (deja) {
        deja.quantite += 1;
    } else {
        rzPanier.push({
            id: idProduit,
            nom: p.nom,
            prix: p.prix,
            categorie: cat,
            quantite: 1,
            detail: ''
        });
    }

    majPanier();
    toast(p.nom + ' ajouté');
}

function retirerLigne(idx) {
    rzPanier.splice(idx, 1);
    majPanier();
}

function majPanier() {
    var nb = 0;
    var tot = 0;
    for (var i = 0; i < rzPanier.length; i++) {
        nb += rzPanier[i].quantite;
        tot += rzPanier[i].prix * rzPanier[i].quantite;
    }

    var pied = document.getElementById('piedPanier');
    document.getElementById('piedNum').textContent = nb;
    document.getElementById('piedTotal').textContent = formaterPrix(tot);

    if (rzPanier.length > 0) {
        pied.style.display = 'block';
    } else {
        pied.style.display = 'none';
    }

    // si la recap est visible on la met aussi a jour
    if (document.getElementById('recapFond').style.display === 'flex') {
        peindreRecap();
    }
}

function peindreRecap() {
    var corps = document.getElementById('recapCorps');
    var pied = document.getElementById('recapPied');
    corps.innerHTML = '';

    if (rzPanier.length === 0) {
        corps.innerHTML = '<p class="recap-vide">Votre panier est encore vide.</p>';
        pied.style.display = 'none';
        return;
    }

    for (var i = 0; i < rzPanier.length; i++) {
        var l = rzPanier[i];
        var div = document.createElement('div');
        div.className = 'recap-ligne';
        var qte = l.quantite > 1 ? ' × ' + l.quantite : '';
        var det = l.detail ? '<small>' + l.detail + '</small>' : '';
        div.innerHTML = '<div class="recap-ligne-info">'
                      +     '<p>' + l.nom + qte + '</p>'
                      +     det
                      + '</div>'
                      + '<p class="recap-ligne-prix">' + (l.prix * l.quantite).toFixed(2) + ' €</p>'
                      + '<button class="recap-ligne-x">×</button>';
        (function (n) {
            div.querySelector('.recap-ligne-x').addEventListener('click', function () {
                retirerLigne(n);
            });
        })(i);
        corps.appendChild(div);
    }

    var tot = 0;
    for (var j = 0; j < rzPanier.length; j++) tot += rzPanier[j].prix * rzPanier[j].quantite;
    document.getElementById('recapTotalAff').textContent = formaterPrix(tot);
    pied.style.display = 'block';
}

function ouvrirRecap() {
    document.getElementById('recapFond').style.display = 'flex';
    peindreRecap();
}

function fermerRecap() {
    document.getElementById('recapFond').style.display = 'none';
}

// === composer menu ===

function ouvrirComp(idMenu) {
    var m = chercher(idMenu, 'menus');
    if (!m) return;

    rzMenuEnCours = m;
    rzSelAccomp = null;
    rzSelBoisson = null;
    rzSelSauce = null;

    document.getElementById('compTitre').textContent = m.nom;

    var accs = (rzProd.frites || []).concat(rzProd.salades || []);
    peindrePuces('compAccomp', accs, 'accomp', true);
    peindrePuces('compBoisson', rzProd.boissons || [], 'boisson', true);
    peindrePuces('compSauce',   rzProd.sauces   || [], 'sauce',   false);

    document.getElementById('compFond').style.display = 'flex';
}

function peindrePuces(idCible, liste, type, avecTailles) {
    var zone = document.getElementById(idCible);
    zone.innerHTML = '';

    for (var i = 0; i < liste.length; i++) {
        if (avecTailles) {
            zone.appendChild(creerPuce(liste[i], type, 'petite', 0));
            zone.appendChild(creerPuce(liste[i], type, 'grande', 0.5));
        } else {
            zone.appendChild(creerPuce(liste[i], type, '', 0));
        }
    }
}

function creerPuce(produit, type, taille, supp) {
    var b = document.createElement('button');
    b.className = 'puce';
    b.dataset.type = type;

    var lib = (taille === 'grande') ? 'Grande ' + produit.nom : produit.nom;
    b.textContent = lib + ' · ' + (produit.prix + supp).toFixed(2) + ' €';

    b.addEventListener('click', function () {
        var p = document.querySelectorAll('.puce[data-type="' + type + '"]');
        for (var k = 0; k < p.length; k++) p[k].classList.remove('puce-on');
        b.classList.add('puce-on');

        if (type === 'accomp')  rzSelAccomp  = { produit: produit, taille: taille, supp: supp };
        if (type === 'boisson') rzSelBoisson = { produit: produit, taille: taille, supp: supp };
        if (type === 'sauce')   rzSelSauce   = { produit: produit };
    });

    return b;
}

function fermerComp() {
    document.getElementById('compFond').style.display = 'none';
    rzMenuEnCours = null;
}

function finirComp() {
    if (!rzSelAccomp || !rzSelBoisson || !rzSelSauce) {
        alert('Il manque un accompagnement, une boisson ou une sauce.');
        return;
    }

    var m = rzMenuEnCours;
    var prix = m.prix
             + rzSelAccomp.produit.prix + rzSelAccomp.supp
             + rzSelBoisson.produit.prix + rzSelBoisson.supp
             + rzSelSauce.produit.prix;
    var nomA = rzSelAccomp.taille === 'grande' ? 'Grande ' + rzSelAccomp.produit.nom : rzSelAccomp.produit.nom;
    var nomB = rzSelBoisson.taille === 'grande' ? 'Grande ' + rzSelBoisson.produit.nom : rzSelBoisson.produit.nom;

    rzPanier.push({
        id: m.id,
        nom: m.nom,
        prix: prix,
        categorie: 'menus',
        quantite: 1,
        detail: nomA + ' · ' + nomB + ' · ' + rzSelSauce.produit.nom
    });

    fermerComp();
    majPanier();
    ouvrirRecap();
}

// === validation + envoi ===

function passerValidation() {
    if (rzPanier.length === 0) return;
    fermerRecap();

    var r = document.getElementById('numRecap');
    r.innerHTML = '';
    var tot = 0;
    for (var i = 0; i < rzPanier.length; i++) {
        var l = rzPanier[i];
        r.innerHTML += '<p class="num-recap-li"><strong>' + l.nom + '</strong> × ' + l.quantite
                     + ' — ' + (l.prix * l.quantite).toFixed(2) + ' €</p>';
        tot += l.prix * l.quantite;
    }
    r.innerHTML += '<p class="num-recap-tot">Total : ' + formaterPrix(tot) + '</p>';

    document.getElementById('numFond').style.display = 'flex';
}

function retourPanier() {
    document.getElementById('numFond').style.display = 'none';
    ouvrirRecap();
}

function envoyer() {
    var champ = document.getElementById('numChamp');
    var num = parseInt(champ.value, 10);
    if (!num || num < 1 || num > 999) {
        document.getElementById('numErr').style.display = 'block';
        return;
    }
    document.getElementById('numErr').style.display = 'none';

    var tot = 0;
    for (var i = 0; i < rzPanier.length; i++) tot += rzPanier[i].prix * rzPanier[i].quantite;

    var corps = {
        numero_client: num,
        type: rzMode,
        total: tot,
        articles: []
    };
    for (var j = 0; j < rzPanier.length; j++) {
        corps.articles.push({
            produit_id: rzPanier[j].id,
            nom: rzPanier[j].nom,
            quantite: rzPanier[j].quantite,
            prix_unitaire: rzPanier[j].prix
        });
    }

    fetch('/api/commande.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(corps)
    }).then(function () {
        afficherTicket(num, tot);
    }).catch(function () {
        afficherTicket(num, tot);
    });
}

function afficherTicket(num, tot) {
    document.getElementById('numFond').style.display = 'none';
    document.getElementById('ticNum').textContent = num;
    document.getElementById('ticMode').textContent = rzMode === 'sur_place' ? '🍽️ Sur place' : '🥡 À emporter';

    var ul = document.getElementById('ticLignes');
    ul.innerHTML = '';
    for (var i = 0; i < rzPanier.length; i++) {
        var li = document.createElement('li');
        li.textContent = rzPanier[i].nom + ' × ' + rzPanier[i].quantite;
        ul.appendChild(li);
    }

    document.getElementById('ticTot').textContent = 'Total : ' + formaterPrix(tot);
    document.getElementById('ticAttente').textContent = Math.floor(Math.random() * 15) + 5;
    document.getElementById('ticFond').style.display = 'flex';
}

function recommencer() {
    rzPanier = [];
    rzMode = '';
    majPanier();
    document.getElementById('ticFond').style.display = 'none';
    document.getElementById('numChamp').value = '';
    document.getElementById('accueil').style.display = 'flex';
    document.getElementById('vueCarte').style.display = 'none';
}

function lancer(mode) {
    rzMode = mode;
    document.getElementById('accueil').style.display = 'none';
    document.getElementById('vueCarte').style.display = 'block';
}

// === utilitaires ===

function chercher(id, cat) {
    var liste = rzProd[cat] || [];
    for (var i = 0; i < liste.length; i++) {
        if (liste[i].id === id) return liste[i];
    }
    return null;
}

function premiereMaj(t) {
    return t ? t.charAt(0).toUpperCase() + t.slice(1) : '';
}

function formaterPrix(p) {
    return p.toFixed(2).replace('.', ',') + ' €';
}

function toast(message) {
    // notif via Toastify (chargée en CDN dans index.html)
    if (typeof Toastify !== 'undefined') {
        Toastify({
            text: '✓ ' + message,
            duration: 1700,
            gravity: 'bottom',
            position: 'center',
            style: {
                background: '#27ae60',
                color: 'white',
                fontWeight: '700',
                borderRadius: '24px',
                padding: '11px 22px'
            }
        }).showToast();
        return;
    }
    // fallback maison si la lib n'a pas chargé
    var d = document.createElement('div');
    d.className = 'toast';
    d.textContent = '✓ ' + message;
    document.body.appendChild(d);
    setTimeout(function () { d.remove(); }, 1700);
}

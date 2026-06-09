var panier = {};
var restoId = null;

function ouvrirDialog(id) {
    restoId = id;
    panier = {}; 

    var resto = RESTOS[id];
    var menu = MENUS[id] || {};

    // Header
    document.getElementById('dlgImg').src = '../assets/img/' + (resto.image || 'default_resto.jpg');
    document.getElementById('dlgNom').textContent = resto.nom;
    document.getElementById('dlgAdresse').textContent = resto.adresse;

    // Construction du menu
    var html = '';
    var plats = menu.plats || [];
    var boissons = menu.boissons || [];

    if (plats.length > 0) {
        html += '<p class="dlg-titre-section">Plats</p>';
        plats.forEach(p => { html += creerLigne(p, 'plat'); });
    }
    if (boissons.length > 0) {
        html += '<p class="dlg-titre-section">Boissons</p>';
        boissons.forEach(b => { html += creerLigne(b, 'boisson'); });
    }
    if (plats.length === 0 && boissons.length === 0) {
        html = '<p style="padding:24px;text-align:center;color:#aaa">Aucun article disponible.</p>';
    }

    document.getElementById('dlgCorps').innerHTML = html;
    document.getElementById('dlgPied').style.display = 'none'; // Cacher le pied par défaut
    
    majPanier();
    document.getElementById('dialogMenu').showModal();
}

function creerLigne(article, type) {
    var cle = type + '_' + article.id;
    var img = '../assets/img/' + (article.image || 'Memphis.jpg');
    var desc = article.description ? article.description.substring(0, 50) + '...' : '';

    return `
        <div class="article">
            <img src="${img}" onerror="this.src='../assets/img/Memphis.jpg'">
            <div class="article-info">
                <strong>${article.nom}</strong>
                <span>${desc}</span>
            </div>
            <span class="article-prix">${article.prix.toFixed(2)} €</span>
            <div class="qte">
                <button onclick="changerQuantite('${cle}',${article.id},'${type}','${article.nom.replace(/'/g, "\\'")}',${article.prix},-1)">−</button>
                <span class="nb" id="nb_${cle}">0</span>
                <button onclick="changerQuantite('${cle}',${article.id},'${type}','${article.nom.replace(/'/g, "\\'")}',${article.prix},1)">+</button>
            </div>
        </div>`;
}

function changerQuantite(cle, id, type, nom, prix, delta) {
    if (!panier[cle]) {
        panier[cle] = { id: id, type: type, nom: nom, prix: prix, qte: 0 };
    }

    panier[cle].qte += delta;
    if (panier[cle].qte < 0) panier[cle].qte = 0;

    document.getElementById('nb_' + cle).textContent = panier[cle].qte;
    majPanier();
}

function majPanier() {
    var total = 0;
    var nbArticles = 0;
    var html = '';

    for (var cle in panier) {
        var a = panier[cle];
        if (a.qte > 0) {
            var sousTotal = a.prix * a.qte;
            total += sousTotal;
            nbArticles++;
            html += `<div class="recap-ligne">
                        <span>${a.qte}× ${a.nom}</span>
                        <span>${sousTotal.toFixed(2)} €</span>
                    </div>`;
        }
    }

    var pied = document.getElementById('dlgPied');
    if (nbArticles > 0) {
        pied.style.display = 'block';
        document.getElementById('dlgRecap').innerHTML = html;
        document.getElementById('dlgTotal').textContent = total.toFixed(2) + ' €';
    } else {
        pied.style.display = 'none';
    }
}

function validerCommande() {
    var adresse = document.getElementById('dlgAdresseLiv').value.trim();
    if (!adresse) {
        alert('Veuillez entrer une adresse de livraison.');
        return;
    }

    var items = [];
    for (var cle in panier) {
        if (panier[cle].qte > 0) items.push(panier[cle]);
    }

    document.getElementById('fResto').value = restoId;
    document.getElementById('fAdresse').value = adresse;
    document.getElementById('fItems').value = JSON.stringify(items);
    document.getElementById('formCmd').submit();
}

document.getElementById('dialogMenu').addEventListener('close', () => {
    panier = {};
    restoId = null;
});
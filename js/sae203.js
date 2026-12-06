// code JS SAE203

// Menu
function menu() {
    // On cible les balises de classe "rubrique" (les liens principaux)
    const rubriques = document.querySelectorAll('.rubrique');

    rubriques.forEach(rubrique => {
        const sousMenu = rubrique.nextElementSibling; 
        const elementLi = rubrique.parentElement; 

        // 1er ecouteur : quand on clic sur la rubrique
        rubrique.addEventListener('click', function(event) {
            
            // le comportement par défaut du clic
            event.preventDefault();

            // refermer un sous-menu déjà ouvert en utilisant contains()
            // On cherche tous les autres sous-menus
            const autresSousMenus = document.querySelectorAll('nav > ul > li > ul');
            autresSousMenus.forEach(autreMenu => {
                // Si c'est un AUTRE menu et qu'il contient la classe 'visible', on la retire
                if (autreMenu !== sousMenu && autreMenu.classList.contains('visible')) {
                    autreMenu.classList.remove('visible');
                }
            });

            // On ajoute/supprime la classe 'visible' sur le sous-menu cliqué
            sousMenu.classList.toggle('visible');
        });

        // Refermer au survol (mouseleave) de la boîte <li> associée
        elementLi.addEventListener('mouseleave', function() {
            // On vérifie s'il est ouvert avec contains() avant de le fermer
            if (sousMenu.classList.contains('visible')) {
                sousMenu.classList.remove('visible');
            }
        });
    });
}

// Monom
function monom() {
    // Récupération de la balise meta auhor
    const baliseMetaAuteur = document.querySelector('meta[name="author"]');

    // Récupération du nom
    const nomAuteur = baliseMetaAuteur.getAttribute('content');

    // Récupération de la totalité des éléments qui on la classe "monnom"
    const elementsMonom = document.querySelectorAll('.monom');

    // On remplace la totalité des éléments qui ont la classe "mon nom" par le nom de l'auteur
    elementsMonom.forEach(function(element) {
        element.textContent = nomAuteur;
    });

}

// Footer
function footer() {

		// 1 - Modification de la date

    const baliseTime = document.querySelector('time');

    const dateBrute = baliseTime.getAttribute('datetime');

    // J'instancie l'objet Date par la date récupéré précédement
    const maDate = new Date(dateBrute);

    // adapter en date française
    const dateFormatee = maDate.toLocaleString(); 

    // on remplace la date dans le code html
    baliseTime.textContent = dateFormatee;


		// 2 - Génération du numéro de téléphone

	const telNum = [2,3,0,5,0,0,3,0]; // le vrai tel est +33 2 33 33 50 00
	const telId = [1,6,6,1,3,5,7,2]; // positions dans telNum pour obtenir le numéro
	
	// récupérer le nœud a du téléphone
	let telNode = document.querySelector('footer>address>a:first-of-type');
	let txt = "+332";

	// reconstruire le numéro à partir des tableaux
	for (let i = 0; i < telId.length; i++) txt += telNum[telId[i]];

	// écraser la valeur de l’attribut et le contenu de la balise a
	telNode.setAttribute('href',"tel:"+txt);
	telNode.innerText = "Phone: "+txt;


	// 3 - Génération de l'email 

    const emailChars = ['m', 'i', '@', 'u', 'n', 'v', '.', 'f', 'r']; // le vrai mail est mmi@univ.fr
    const emailId = [0, 0, 1, 2, 3, 4, 1, 5, 6, 7, 8]; // positions dans telNum pour obtenir le numéro

    // récupération du nœud a du mail
    let emailNode = document.querySelector('footer > address > a:last-of-type');
    let emailTxt = "";

    // Reconstruire l'email avec la boucle
    for (let i = 0; i < emailId.length; i++) {
        emailTxt += emailChars[emailId[i]];
    }

    // écraser la valeur de l’attribut et le contenu de la balise a
    emailNode.setAttribute('href', 'mailto:' + emailTxt);
    emailNode.innerText = "Email : " + emailTxt;
}


// Fonction trierCol(colintitu,table)
function trierCol(colintitu, table) {
    var rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
    
    // 1. On met à jour l'ordre (asc ou desc) de la colonne
    if (orderCol[colintitu] === "none" || orderCol[colintitu] === "desc") {
        orderCol[colintitu] = "asc";
    } else {
        orderCol[colintitu] = "desc";
    }
    
    // On réinitialise les autres colonnes à "none"
    for (const elt in orderCol) {
        if (elt !== colintitu) orderCol[elt] = "none";
    }
    
    dir = orderCol[colintitu];
    var n = indexCol[colintitu];
    switching = true;
    
    // 2. Boucle de tri (Algorithme du tri à bulles sur le DOM)
    while (switching) {
        switching = false;
        rows = table.rows;
        
        // On parcourt toutes les lignes du tableau (sauf l'en-tête à l'index 0)
        for (i = 1; i < (rows.length - 1); i++) {
            shouldSwitch = false;
            
            // Récupération des deux cellules consécutives à comparer
            x = rows[i].getElementsByTagName("td")[n];
            y = rows[i + 1].getElementsByTagName("td")[n];
            
            if (x && y) {
                // Comparaison en minuscules pour ignorer la casse
                var xContent = x.textContent || x.innerText;
                var yContent = y.textContent || y.innerText;
                
                if (dir == "asc") {
                    if (xContent.toLowerCase() > yContent.toLowerCase()) {
                        shouldSwitch = true;
                        break;
                    }
                } else if (dir == "desc") {
                    if (xContent.toLowerCase() < yContent.toLowerCase()) {
                        shouldSwitch = true;
                        break;
                    }
                }
            }
        }
        
        // 3. Si un échange est nécessaire, on déplace la ligne dans le DOM
        if (shouldSwitch) {
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
            switchcount++;
        }
    }
}


// Fonction principale
window.addEventListener('DOMContentLoaded',function() {

	// fonctionnalités du menu
	menu();

	// ajouter l'auteur au contenu de classe monom
	monom();

	// générer les éléments du footer
	footer();

});
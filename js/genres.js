
// compléter avec le code local au fichier
addEventListener('DOMContentLoaded',function(){
			
	// variables globales
	const fichierPhp = "affichage/genres.php"; // à changer par affichage/genres.php lorsque le Php est fait
	const selectGenre = document.getElementById('selectGenre'); // la liste de genres
	const selectFilm = document.getElementById('selectFilm');
	const para = document.querySelector('main>section>form>p');
	const submit = document.querySelector("main>section>form>input[type='submit']");

	// ------------------
	// gestion de l'accès aux données des listes
	if (selectGenre.length === 1 || selectGenre.value === 'defaut') { // pas de genre sélectionné, pas de sélection possible pour les films ni le bouton submit
		selectFilm.setAttribute('disabled',"disabled");
		para.innerText = "Aucun genre sélectionné.";
		submit.setAttribute('disabled','disabled');
	}
	else { // un genre est sélectionné, on force a sélectionner un film
		selectFilm.value = "defaut";
		para.innerText = "Aucun film sélectionné.";					
		submit.setAttribute('disabled','disabled');
	}

	// ------------------
	// comportement sur sélection d'un genre : soumet le formulaire pour récupérer la liste des films associés au genre sélectionné
	selectGenre.addEventListener('change',function(event) {
		const form = event.currentTarget.parentNode;
		form.action = fichierPhp;
		selectFilm.value = "defaut";
		form.submit();
	});

	// ------------------
	// comportement sur sélection d'un film : active le bouton
	function removeDisabled() {
		submit.removeAttribute("disabled");
		selectFilm.removeEventListener('change',removeDisabled);
	}

	selectFilm.addEventListener('change',removeDisabled);
	selectFilm.addEventListener('change',function() {
		para.innerText = selectFilm.selectedOptions[0].innerText + " sélectionné.";
	});

});
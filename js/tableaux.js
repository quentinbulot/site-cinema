var indexCol = []
var orderCol = []

function updateOrder(colintitu){
    for (const elt in orderCol) {
        if(elt != colintitu) orderCol[elt] = "none";
        else{
            if(orderCol[elt] == "none" || orderCol[elt] == "desc") orderCol[elt] = "asc"
            else orderCol[elt] = "desc"
        }               
    }
}

// trier selon une colonne
function trierCol(colintitu, table) {
  
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0, n = indexCol[colintitu];
  switching = true;
  // Set the sorting direction to ascending:
  updateOrder(colintitu);
  dir = orderCol[colintitu];
  //console.log(dir);
  /* Make a loop that will continue until
  no switching has been done: */
  while (switching) {
    // Start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /* Loop through all table rows (except the
    first, which contains table headers): */
    for (i = 1; i < (rows.length - 1); i++) {
      // Start by saying there should be no switching:
      shouldSwitch = false;
      /* Get the two elements you want to compare,
      one from current row and one from the next: */
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /* Check if the two rows should switch place,
      based on the direction, asc or desc: */
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          // If so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          // If so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /* If a switch has been marked, make the switch
      and mark that a switch has been done: */
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      // Each time a switch is done, increase this count by 1:
      switchcount++;
    } 
  }

}

// Mise en place du tri pour le tableau fourni en argument
function trier(table) {
    const ths = table.querySelectorAll('thead>tr>th');
    let i = 0;
    for (const th of ths) {
        indexCol[th.textContent] = i++;
        orderCol[th.textContent] = "none";
        th.addEventListener('click', function(){
            trierCol(th.textContent,table);
        });
    }
}

function effectuerRecherche(colintitu, filtre, table) {
    let input, tr, td, i, txtValue;
    tr = table.getElementsByTagName("tr");
    const n = indexCol[colintitu]
    for (let i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[n];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filtre) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }       
    }
  }


function resetRecherche(table) {
    let tr = table.getElementsByTagName("tr");
    for (let i = 0; i < tr.length; i++) {
          tr[i].style.display = ""; 
    }
  }

  function preparerRecherche(monSelect, monInputRech, bouton, table){

    //remplir la liste déroulante avec les champs necessaires
    const ths = table.querySelectorAll('thead>tr>th');
    
    for (const th of ths) {
        let option = document.createElement("option");
        option.setAttribute("value", th.textContent);
        option.textContent = th.textContent;
        monSelect.appendChild(option);
    }

    //input recherche
    monInputRech.addEventListener("keyup", function(){
        const colintitu = monSelect.options[monSelect.selectedIndex].text;
        const filter = this.value.toUpperCase();     
        effectuerRecherche(colintitu, filter,table)
    })

    //button reset
    bouton.addEventListener("click", function(){
        monInputRech.value = "";
        monSelect.selectedIndex = 0;
        resetRecherche(table);
    })

    //quand select change de valeur
    monSelect.addEventListener("change", function(){
        monInputRech.value = "";
        resetRecherche(table);
    })


    

  }
function testStato() {
  // var tipo = document.getElementById("coloreBgStato").value;
  // alert(tipo);
  var sfondo = document.getElementById("coloreBgStato").value;
  var testo = document.getElementById("coloreTextStato").value;
  document.getElementById("btnStatoEsempio").style.backgroundColor = sfondo;
  document.getElementById("btnStatoEsempio").style.color = testo;
}

function configuraCampagna(n) {
  valoreTitoli = "";
  valoreAttivi = "";
  valoreEN = "";
  valoreAg = "";
  valoreER = "";
  valoreEC = "";
  valoreEAlt = "";
  valoreElencoEAlt = "";
  for (let i = 0; i < n; i++) {
    if (i == n - 1) {
      valoreCampoTitolo = jQuery("#StConfTitolo_" + i).text();
      valoreCampoAttivo = jQuery("#StConfAttivo_" + i).val();
      valoreCampoEN = jQuery("#StConfEN_" + i).val();
      valoreCampoAg = jQuery("#StConfAg_" + i).val();
      valoreCampoER = jQuery("#StConfER_" + i).val();
      valoreCampoEC = jQuery("#StConfEC_" + i).val();
      valoreCampoEAlt = jQuery("#StConfEAlt_" + i).val();
      valoreCampoElencoEAlt = jQuery("#StConfElencoEmailAlt_" + i).val();
    } else {
      valoreCampoTitolo = jQuery("#StConfTitolo_" + i).text() + "|";
      valoreCampoAttivo = jQuery("#StConfAttivo_" + i).val() + "|";
      valoreCampoEN = jQuery("#StConfEN_" + i).val() + "|";
      valoreCampoAg = jQuery("#StConfAg_" + i).val() + "|";
      valoreCampoER = jQuery("#StConfER_" + i).val() + "|";
      valoreCampoEC = jQuery("#StConfEC_" + i).val() + "|";
      valoreCampoEAlt = jQuery("#StConfEAlt_" + i).val() + "|";
      valoreCampoElencoEAlt = jQuery("#StConfElencoEmailAlt_" + i).val() + "|";
    }
    valoreTitoli += valoreCampoTitolo;
    valoreAttivi += valoreCampoAttivo;
    valoreEN += valoreCampoEN;
    valoreAg += valoreCampoAg;
    valoreER += valoreCampoER;
    valoreEC += valoreCampoEC;
    valoreEAlt += valoreCampoEAlt;
    valoreElencoEAlt += valoreCampoElencoEAlt;
  }
  jQuery("#StConfTitolo_Completo").val(valoreTitoli);
  jQuery("#StConfAttivo_Completo").val(valoreAttivi);
  jQuery("#StConfEN_Completo").val(valoreEN);
  jQuery("#StConfAg_Completo").val(valoreAg);
  jQuery("#StConfER_Completo").val(valoreER);
  jQuery("#StConfEC_Completo").val(valoreEC);
  jQuery("#StConfEAlt_Completo").val(valoreEAlt);
  jQuery("#StConfElenchiEAlt_Completo").val(valoreElencoEAlt);
  jQuery("#aggiorna1").css("color", "#2271b1");
  jQuery("#aggiorna1").css("display", "block");
  jQuery("#aggiorna2").css("color", "#2271b1");
  jQuery("#aggiorna2").css("display", "block");
}

jQuery(".scltCamp").change(function () {
  jQuery("#btnSalva1").css("background-color", "#ff0000");
  jQuery("#btnSalva2").css("background-color", "#ff0000");
});
jQuery(".scltCampTxt").keyup(function () {
  jQuery("#btnSalva1").css("background-color", "#ff0000");
  jQuery("#btnSalva2").css("background-color", "#ff0000");
});

// function attivaAgenti(t, n) {
//   listaRes = "";
//   for (let i = 0; i <= n; i++) {
//     if (i == n) {
//       elmId = "#res_" + i;
//       elmVal = $(elmId).val() + "|";
//     } else {
//       elmId = "#res_" + i;
//       elmVal = $(elmId).val();
//     }
//     listaRes+=elmVal;
//   }
//   jQuery("#listaResellerCampagna").val(listaRes);

// }

jQuery(".selRes").change(function () {
  creaListeResAge();
});
jQuery(".selAge").change(function () {
  creaListeResAge();
});
function creaListeResAge() {
  jQuery("#listaResellerCampagna").val("");
  listaRes = "";
  jQuery("#listaAgentiCampagna").val("");
  listaAge = "";
  jQuery(".selRes").each(function () {
    selResVal = jQuery(this).val();
    if (selResVal != 0) {
      listaRes += selResVal + "|";
      jQuery(this).parents(".bloccoResellerAgenti").find(".selAge").each(function () {
        selAgeVal = jQuery(this).val();
        if (selAgeVal != 0) {
          listaAge += selAgeVal + "|";
        } 
      });
    }
  });
  numCharListaRes = listaRes.length;
  listaResPulita = listaRes.slice(0, numCharListaRes - 1);
  jQuery("#listaResellerCampagna").val(listaResPulita);
  numCharListaAge = listaAge.length;
  listaAgePulita = listaAge.slice(0, numCharListaAge - 1);
  jQuery("#listaAgentiCampagna").val(listaAgePulita);
  jQuery("#salvaResAge").css("display", "block");
}
//abilita ruoli per stati
jQuery(".selAbilitaRuolo").change(function () {
  listaRuoli = "";
  jQuery(".selAbilitaRuolo").each(function () {
    selAbilitaRuoloVal = jQuery(this).val();
    if (selAbilitaRuoloVal != 0) {
      nomeRuoloDAabilitare = jQuery(this).parents(".bloccoAbilitaRuolo").find(".nomeAbilitaRuolo").text();
      listaRuoli += nomeRuoloDAabilitare + "|";
    }
  });
  // alert("Stai abilitando i ruoli: "+listaRuoli);
  
  jQuery("#ruoloEsclusivoStato").val(listaRuoli);
  jQuery("#salvaAbilitazRuoli").css('display','block');
  // abilitaRuoli();
});
jQuery("#agenteLeadScegliBtn").click(function () {
  nuovoAgente = jQuery("#agenteLeadScegli").val();
  if (nuovoAgente != "") {
    jQuery("#agenteLead").val(nuovoAgente);
    jQuery("#agenteLeadScegliAvviso").css("display", "inline");
  }
});

function aggiungiListino(elm) {
  // lisitni = jQuery("#prodListino").val();
  listini = document.querySelector("#prodListino").value;

  valore = jQuery("#prodListinoScegli").val();
  if (listini && listini!="") {
    valoreTot = listini + "," + valore;
  } else {
    valoreTot = valore;
  }
  jQuery("#prodListino").val(valoreTot);
  jQuery(elm).css("display", "none");
  jQuery("#salvaListini").css("display", "block");
  
}
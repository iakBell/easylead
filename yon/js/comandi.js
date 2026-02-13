// Fallback per themeBaseUrl se non definito da header.php (es. cache o template diverso)
if (typeof themeBaseUrl === 'undefined') {
  var themeBaseUrl = (typeof siteBaseUrl !== 'undefined' ? siteBaseUrl : '') + '/wp-content/themes/yon';
}

function menu_toggle() {
  $("nav#menu-navigazione").toggle();
}

function toggleNotaMov(btnEl) {
  var el = btnEl.nextElementSibling;
  if (!el || !el.classList.contains("movNoteTesto")) return;
  el.classList.toggle("d-none");
  var icon = btnEl.querySelector("i");
  if (icon) {
    if (el.classList.contains("d-none")) {
      icon.classList.remove("ph-eye-slash");
      icon.classList.add("ph-eye");
    } else {
      icon.classList.remove("ph-eye");
      icon.classList.add("ph-eye-slash");
    }
  }
}

$(function () {
  /* alert('item'); */
  $(".carousel-inner .carousel-item:first-child").addClass("active");
  $(".carousel-indicators li:first-child").addClass("active");
});

$(function () {
  $(window).scroll(function () {
    var somma = 100; // i px dopo i quali parte tutto
    var somma_inf = somma - 41;
    if ($(this).scrollTop() >= somma) {
      // alert('test');
      // var limite = $(this).scrollTop();
      //alert(limite);
      // $("#test1").text("limite");
      $(".logo-img-grande").addClass("min-logo");
      $(".logo-img-grande").removeClass("max-logo");
      // var limite = somma - 41;
      // window.scrollTo(0, limite);
      // var limite = somma;
    } else if ($(this).scrollTop() < somma_inf) {
      // se si rientra sotto i px indicti..
      // var limite = $(this).scrollTop();
      // $("#test1").text(limite);
      $(".logo-img-grande").addClass("max-logo");
      $(".logo-img-grande").removeClass("min-logo");
    }
  });
});

$(function () {
  // alert('item');
  $("ul.navbar-nav li").addClass("nav-item");
  $("ul.navbar-nav li a").addClass("nav-link");
  $("ul.navbar-nav li.menu-item-has-children").addClass("dropdown");
  $("ul.navbar-nav li.menu-item-has-children>a").addClass("dropdown-toggle");
  $("a.dropdown-toggle").attr({ "data-bs-toggle": "dropdown", role: "button", "aria-expanded": "false" });
  $("a.dropdown-toggle").append("<span class='caret'></span>");
  $("ul.navbar-nav ul.sub-menu").addClass("dropdown-menu");
});

/*commenti*/
$(function () {
  /* alert('item'); */
  //$('#comments').addClass('col-xs-12 col-sm-12 col-md-12 col-lg-12');
  $("#comments .comment-form-author").addClass("form-group");
  $("#comments #author").addClass("form-control");
  $("#comments .comment-form-email").addClass("form-group");
  $("#comments  #email").addClass("form-control");
  $("#comments .comment-form-url").addClass("form-group");
  $("#comments  #url").addClass("form-control");
  $("#comments .comment-form-comment").addClass("form-group");
  $("#comments  #comment").addClass("form-control");
});

/* INIZIO EASY LEADS */

// $(".selezProd").hover(function(){
//   $(this).parentsUntil("#elencoProdottiScegli").addClass("bg-ev-giallo");
// });
// $(".selezProd").mouseleave(function(){
//   $(this).parentsUntil("#elencoProdottiScegli").removeClass("bg-ev-giallo");
// });

$("#apriElencoProd").click(function(){
  $("#apriElencoProd").addClass("d-none");
  $("#elencoProdottiScegli").removeClass("d-none");
  $("#prodReset").removeClass("d-none");
});


$("#cercaNomeProd").keyup(function () {
  stringa = $("#cercaNomeProd").val();
  $(".rigaProd").each(function(){
    valore = $(this).find(".prodNome").text();
    result = valore.match(stringa);
    if (result != null) {
      $(this).css("display","table-row");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  // if (resetValore == 1) {
    //   $("#stringTitolo").val("");
    // }
  });
  

  $("#cercaListinoProd").change(function () {
    stringa = $("#cercaListinoProd").val();
    $(".rigaProd").each(function(){
      valore = $(this).find(".prodListino").text();
      result = valore.match(stringa);
      if (result != null) {
        $(this).css("display","table-row");
        resetValore = 0;
      } else {
        $(this).css("display", "none");
        resetValore = 1;
      }
    });
    // if (resetValore == 1) {
      //   $("#stringTitolo").val("");
      // }
  });
    
  function logMov(id) {
    rigaMov = $("#mov_" + id);
    $("#logMovContenuto").html(rigaMov.find(".movContenuto").html());
    $("#logMovTit").text(rigaMov.find(".movTitolo").text());
  }
  function modificaMov(id) {
    $("#modificaMovID").val(id);
    rigaMov = $("#mov_" + id);
    
    // Converti data inserimento da dd/mm/yyyy a yyyy-mm-dd
    var dataInserimento = rigaMov.find(".movDataInserimento").text();
    if (dataInserimento) {
      var partiDataIns = dataInserimento.split('/');
      if (partiDataIns.length === 3) {
        dataInserimento = partiDataIns[2] + '-' + partiDataIns[1] + '-' + partiDataIns[0];
      }
    }
    $("#modificaMovDataInserimento").val(dataInserimento);
    
    // Converti data flusso da dd/mm/yyyy a yyyy-mm-dd
    var dataFlusso = rigaMov.find(".movDataFlusso").text();
    if (dataFlusso) {
      var partiDataFlu = dataFlusso.split('/');
      if (partiDataFlu.length === 3) {
        dataFlusso = partiDataFlu[2] + '-' + partiDataFlu[1] + '-' + partiDataFlu[0];
      }
    }
    $("#modificaMovDataFlusso").val(dataFlusso);
    
    $("#modificaMovRagSoc").val(rigaMov.find(".movRagSocID").text());
    $("#modificaMovTipo").val(rigaMov.find(".movTipo").text());
    $("#modificaMovCore").val(rigaMov.find(".movCore").text());
    $("#modificaMovCausale").val(rigaMov.find(".movCausale").text());
    var movDestinatarioTipo = rigaMov.find(".movDestinatarioTipo").text();
    switch (movDestinatarioTipo) {
      case "klienti":
        $("#modificaMovDestinatarioKli").val(rigaMov.find(".movDestinatarioID").text());
        $("#tipoKli2").removeClass("d-none");
        $("#tipoRis2").addClass("d-none");
        $("#tipoFor2").addClass("d-none");
        $("#tipologiaKli2").val("tipoKli2");
        break;
      case "risorse":
        $("#modificaMovDestinatarioRisorsa").val(rigaMov.find(".movDestinatarioID").text());
        $("#tipoRis2").removeClass("d-none");
        $("#tipoKli2").addClass("d-none");
        $("#tipoFor2").addClass("d-none");
        $("#tipologiaKli2").val("tipoRis2");
        break;
      case "fornitori":
        $("#modificaMovDestinatarioFornitore").val(rigaMov.find(".movDestinatarioID").text());
        $("#tipoFor2").removeClass("d-none");
        $("#tipoKli2").addClass("d-none");
        $("#tipoRis2").addClass("d-none");
        $("#tipologiaKli2").val("tipoFor2");
        break;
    }
    $("#modificaMovDestinatario").val(rigaMov.find(".movDestinatarioID").text());
    $("#modificaMovDestinatarioTipo").val(rigaMov.find(".movDestinatarioTipo").text());
    $("#modificaMovStato").val(rigaMov.find(".movStato").text());
    $("#modificaMovTag").val(rigaMov.find(".movTag").text());
    $("#modificaMovImporto").val(rigaMov.find(".movImporto").text());
    $("#modificaMovImportoCent").val(rigaMov.find(".movImportoCent").text());
    $("#modificaMovTipoIVA").val(rigaMov.find(".movTipoIVA").text());
    $("#modificaMovIVA").val(rigaMov.find(".movIVA").text());
    $("#modificaMovVerifica").val(rigaMov.find(".movVerifica").text());
    $("#modificaMovNote").val(rigaMov.find(".movNoteTesto").text());
    $("#modificaMovRicorrente").val(rigaMov.find(".movRicorrente").text());
  }

// $("#").change(function () {
//   stato = $("#cercaListinoProd").val();
//   $(".rigaProd").each(function(){
//     listiniElenco = $(this).find(".prodListino").text();
//     listiniArray = listiniElenco.split(",");
//     for (let listino = 0; listino < listiniArray.length;listino++ ) {
//       if (stato == listiniArray[listino]) {
//         $(this).css("display","table-row");
//         resetValore = 0;
//         break;
//       } else {
//         $(this).css("display", "none");
//         resetValore = 1;
        
//       }
//     }
//   });
//   // if (resetValore == 1) {
//     //   // $("#cercaListinoProd").val("");
//     // }
//   });

  function resetFiltriProd() {
    $(".rigaProd").each(function () {
      $(this).css("display", "table-row");
    });     
  }
  
  function resetFiltriCorsista() {
  $(".corsista").each(function () {
    $(this).css("display","table-row");
    $(this).removeClass("d-none");
  });
  $("input[name='stringNome']").val("");
  $("input[name='stringCognome']").val("");
  $("input[name='stringEmail']").val("");
  $("input[name='stringTelefono']").val("");
  $("select[name='elencoKlienti']").val("");
  $("select[name='elencoCorsi']").val("");
}

  
$("#cercaCategoriaProd").change(function () {
  stato = $("#cercaCategoriaProd").val();
  resetValore = 0;
  $(".rigaProd").each(function(){
    valore = $(this).find(".prodCat").text();
    if (valore == stato) {
      $(this).css("display","table-row");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  if (resetValore == 1) {
    $("#cercaCategoriaProd").val("");
  }
});

$("#cercaTipologiaProd").change(function () {
  stato = $("#cercaTipologiaProd").val();
  resetValore = 0;
  $(".rigaProd").each(function(){
    valore = $(this).find(".prodTipo").text();
    if (valore == stato) {
      $(this).css("display","table-row");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  if (resetValore == 1) {
    $("#cercaTipologiaProd").val("");
  }
});

$("#stringTitolo").keyup(function () {
  stringa = $("#stringTitolo").val();
  $(".preventivo").each(function(){
    valore = $(this).find(".datoTitolo").text();
    result = valore.match(stringa);
    if (result != null) {
      $(this).css("display","table-row");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  // if (resetValore == 1) {
  //   $("#stringTitolo").val("");
  // }
});

$("#numAnnoPrev").keyup(function () {
  numAnno = $("#numAnnoPrev").val();
  $(".preventivo").each(function(){
    valore = $(this).find(".datoNumAnno").text();
    result = valore.match(numAnno);
    if (result != null) {
      $(this).css("display","flex");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  // if (resetValore == 1) {
  //   $("#stringTitolo").val("");
  // }
});

function cercaPrevPerData() {
  dataDa = $("#dataDaPrev").val();
	dataDaP = Date.parse( dataDa );
  dataAl = $("#dataAlPrev").val();
  dataAlP = Date.parse(dataAl);
  $(".preventivo").each(function () {
    dataPrev = $(this).find(".datoData").text();
    dataPrevP = Date.parse(dataPrev);
    if (dataAlP) {
      if (dataPrevP >= dataDaP && dataAlP >= dataPrevP) {
        $(this).css("display","table-row");
      } else {
        $(this).css("display", "none");
      }
    } else {
      if (dataDaP) {
        if (dataPrevP == dataDaP) {
          $(this).css("display","table-row");
        } else {
          $(this).css("display", "none");
        }
      } else {
        alert("Inserisci almeno la prima data");
      }
      // alert("dal: "+dataDaP+" prev:"+dataPrevP+" al: "+dataAlP);
    }

  });
}
function cercaContrPerData() {
  dataDa = $("#dataDaContr").val();
	dataDaP = Date.parse( dataDa );
  dataAl = $("#dataAlContr").val();
  dataAlP = Date.parse(dataAl);
  $(".contratto").each(function () {
    dataContr = $(this).find(".datoData").text();
    dataContrP = Date.parse(dataContr);
    alert(dataDaP+" - "+dataAlP+" - "+dataContrP);
    if (dataAlP) {
      if (dataContrP >= dataDaP && dataAlP >= dataContrP) {
        $(this).css("display","table-row");
      } else {
        $(this).css("display", "none");
      }
    } else {
      if (dataDaP) {
        if (dataContrP == dataDaP) {
          $(this).css("display","table-row");
        } else {
          $(this).css("display", "none");
        }
      } else {
        alert("Inserisci almeno la prima data");
      }
      // alert("dal: "+dataDaP+" prev:"+dataPrevP+" al: "+dataAlP);
    }

  });
}
function cercaPerData(Dal, Al,riga,dove) { 
  dataDa = $(Dal).val();
  dataAl = $(Al).val();
  
  // Funzione per normalizzare la data e convertirla in formato numerico YYYYMMDD
  function normalizzaData(dataString) {
    if (!dataString || dataString.trim() === "") return null;
    
    var anno, mese, giorno;
    
    // Provo a riconoscere il formato della data
    // Formato YYYY-MM-DD (da input type="date")
    if (dataString.match(/^\d{4}-\d{2}-\d{2}$/)) {
      var parti = dataString.split('-');
      anno = parseInt(parti[0], 10);
      mese = parseInt(parti[1], 10);
      giorno = parseInt(parti[2], 10);
    }
    // Formato DD/MM/YYYY o DD-MM-YYYY
    else if (dataString.match(/^\d{2}[\/\-]\d{2}[\/\-]\d{4}$/)) {
      var separatore = dataString.includes('/') ? '/' : '-';
      var parti = dataString.split(separatore);
      giorno = parseInt(parti[0], 10);
      mese = parseInt(parti[1], 10);
      anno = parseInt(parti[2], 10);
    }
    // Altri formati: provo a usare Date.parse come fallback
    else {
      var data = new Date(dataString);
      if (isNaN(data.getTime())) return null;
      anno = data.getFullYear();
      mese = data.getMonth() + 1;
      giorno = data.getDate();
    }
    
    // Converto in formato numerico YYYYMMDD per confronto facile
    // Es: 2024-03-15 diventa 20240315
    return anno * 10000 + mese * 100 + giorno;
  }
  
  dataDaP = normalizzaData(dataDa);
  dataAlP = normalizzaData(dataAl);
  
  $(riga).each(function () {
    dataContr = $(this).find(dove).text().trim();
    dataContrP = normalizzaData(dataContr);
    // alert(dataDaP+" - "+dataAlP+" - "+dataContrP);
    if (dataAlP) {
      // alert("nel caso dataAlP");
      if (dataContrP >= dataDaP && dataAlP >= dataContrP) {
        $(this).css("display","table-row");
      } else {
        $(this).css("display", "none");
      }
    } else {
      // alert("nel caso dataAlP null");
      if (dataDaP) {
        // alert("nel caso dataDaP: "+dataDaP+" - dataContrP: "+dataContrP);
        if (dataContrP == dataDaP) {
          $(this).css("display","table-row");
        } else {
          $(this).css("display", "none");
        }
      } else {
        alert("Inserisci almeno la prima data");
      }
      // alert("dal: "+dataDaP+" prev:"+dataPrevP+" al: "+dataAlP);
    }

  });
}

$("#resetFiltriPrev").click(function(){
  $(".preventivo").each(function(){
    $(this).css("display", "table-row");
    $(this).removeClass("d-none");
  });
    $("input[name='numAnnoPrev']").val("");
    $("select[name='elencoEmittenti']").val("");
    $("input[name='stringTitolo']").val("");
    $("select[name='elencoKlienti']").val("");
    $("select[name='elencoStati']").val("");
    $("#dataDaPrev").val("");
    $("#dataAlPrev").val("");
});
$("#resetFiltriContr").click(function(){
  $(".contratto").each(function(){
    $(this).css("display","table-row");
    $(this).removeClass("d-none");
  });
    $("input[name='numAnnoContr']").val("");
    $("input[name='elencoEmittenti']").val("");
    $("input[name='stringTitolo']").val("");
    $("#elencoKlienti").val("");
    $("#elencoStati").val("");
    $("#dataDaContr").val("");
    $("#dataAlContr").val("");
});

$("#resetFiltriSocSpec").click(function(){
  $("#filtroSocSpecRisorsa").val([""]);
  $("#filtroSocSpecMese").val([""]);
  $("#filtroSocSpecAnno").val([""]);
  $("#filtroSocSpecBrand").val([""]);
  if (typeof filtriSocSpecApplica === "function") filtriSocSpecApplica();
});

$("#btnToggleFiltriSocSpec").on("click", function(){
  $("#filtriSocSpecWrapper").slideToggle(300);
});

$("#btnClassificaSocSpec").on("click", function(){
  var $btn = $(this);
  var $totali = $(".soc-spec-row-totale");
  var $dettaglio = $(".soc-spec-row").not(".soc-spec-row-totale");
  var mostraSoloTotali = $totali.length && $totali.first().hasClass("d-none");
  if (mostraSoloTotali) {
    $dettaglio.addClass("d-none").css("display", "none");
    $totali.removeClass("d-none").css("display", "table-row");
    $btn.removeClass("bottoncino-verde").addClass("bottoncino-rosso");
  } else {
    $totali.addClass("d-none").css("display", "none");
    $dettaglio.removeClass("d-none").css("display", "table-row");
    if (typeof filtriSocSpecApplica === "function") filtriSocSpecApplica();
    $btn.removeClass("bottoncino-rosso").addClass("bottoncino-verde");
  }
});

$(function(){
  if ($("#filtroSocSpecRisorsa").length) {
    $("#filtroSocSpecRisorsa").val([""]);
    $("#filtroSocSpecMese").val([""]);
    $("#filtroSocSpecAnno").val([""]);
    $("#filtroSocSpecBrand").val([""]);
  }
});

$("#formInviaRecord").on("submit", function(e){
  e.preventDefault();
  if (typeof window.socSpecInviaRecordAjaxUrl === "undefined" || typeof window.socSpecInviaRecordNonce === "undefined") return;
  var $form = $(this);
  var $err = $("#inviaRecordError");
  var $btn = $("#btnInviaRecordSubmit");
  var email = $("#invia_record_email").val();
  var subject = $("#invia_record_subject").val() || "Record Social Specialist";
  var $table = $(".table-responsive table.table");
  if (!$table.length) {
    $err.removeClass("d-none").text("Nessuna tabella trovata.");
    return;
  }
  function escapeHtml(str) {
    var div = document.createElement("div");
    div.textContent = str;
    return div.innerHTML;
  }
  var classificaAttiva = $("#btnClassificaSocSpec").length && $("#btnClassificaSocSpec").hasClass("bottoncino-rosso");
  var $rows = classificaAttiva
    ? $table.find("tbody tr.soc-spec-row-totale").not(".d-none")
    : $table.find("tbody tr.soc-spec-row").not(".soc-spec-row-totale").not(".d-none");
  if ($rows.length === 0) {
    $err.removeClass("d-none").text("Nessuna riga visibile da inviare. Applica i filtri o azzera i filtri per includere tutte le righe.");
    return;
  }
  var cellStyle = "text-align:left; padding:6px 8px; border:1px solid #ddd;";
  var thStyle = "text-align:left; padding:6px 8px; border:1px solid #ddd; font-weight:bold;";
  var tableStyle = "border-collapse:collapse; width:100%; text-align:left; font-size:14px;";
  var html = "<table style=\"" + tableStyle + "\" border=\"1\"><thead><tr>";

  if (classificaAttiva) {
    html += "<th style=\"" + thStyle + "\">RISORSA</th><th style=\"" + thStyle + "\">BRAND</th><th style=\"" + thStyle + "\">MESE</th><th style=\"" + thStyle + "\">Totale video</th><th style=\"" + thStyle + "\">RISULTATI</th></tr></thead><tbody>";
    $rows.each(function() {
      var $r = $(this);
      var tds = $r.find("td");
      var risorsa = (tds.eq(0).text() || "").trim();
      var brand = (tds.eq(1).text() || "").trim();
      var mese = (tds.eq(2).text() || "").trim();
      var totaleVideo = (tds.eq(3).text() || "").trim();
      var risultati = (tds.eq(7).text() || "").trim();
      html += "<tr><td style=\"" + cellStyle + "\">" + escapeHtml(risorsa) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(brand) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(mese) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(totaleVideo) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(risultati) + "</td></tr>";
    });
  } else {
    html += "<th style=\"" + thStyle + "\">RISORSA</th><th style=\"" + thStyle + "\">BRAND</th><th style=\"" + thStyle + "\">MESE</th><th style=\"" + thStyle + "\">VIDEO ISTITUZIONALE</th><th style=\"" + thStyle + "\">VIDEO CREATIVO</th><th style=\"" + thStyle + "\">RISULTATI</th></tr></thead><tbody>";
    $rows.each(function() {
      var $r = $(this);
      var tds = $r.find("td");
      var risorsa = (tds.eq(0).text() || "").trim();
      var brand = (tds.eq(1).text() || "").trim();
      var mese = (tds.eq(2).text() || "").trim();
      var numIst = $r.find("td").eq(3).find(".ph-check-circle").length;
      var numCre = $r.find("td").eq(4).find(".ph-check-circle").length;
      var risultati = (tds.eq(8).text() || "").trim();
      html += "<tr><td style=\"" + cellStyle + "\">" + escapeHtml(risorsa) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(brand) + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(mese) + "</td><td style=\"" + cellStyle + "\">" + numIst + "</td><td style=\"" + cellStyle + "\">" + numCre + "</td><td style=\"" + cellStyle + "\">" + escapeHtml(risultati) + "</td></tr>";
    });
  }
  html += "</tbody></table>";
  var body = html;
  $err.addClass("d-none").text("");
  $btn.prop("disabled", true);
  $.post(window.socSpecInviaRecordAjaxUrl, {
    invia_record: 1,
    invia_record_nonce: window.socSpecInviaRecordNonce,
    email: email,
    subject: subject,
    body: body
  }).done(function(res){
    if (res === 0 || res === "0" || res === null || typeof res !== "object") {
      $err.removeClass("d-none").text("Il server ha risposto in modo inatteso (probabile sessione scaduta). Esegui di nuovo l\'accesso e riprova. Risposta: " + String(res));
      return;
    }
    if (res && res.success) {
      var modal = bootstrap.Modal.getInstance(document.getElementById("modalInviaRecord"));
      if (modal) modal.hide();
      alert(res.data && res.data.message ? res.data.message : "Email inviata con successo.");
    } else {
      var msg = (res && res.data && res.data.message) ? res.data.message : "Errore durante l\'invio.";
      if (res && res.data && res.data.error_info) msg += " (" + res.data.error_info + ")";
      if (!(res && res.data && res.data.message)) {
        try { msg += " [Debug: " + JSON.stringify(res).substring(0, 200) + "]"; } catch(ignore) {}
      }
      $err.removeClass("d-none").text(msg);
    }
  }).fail(function(xhr){
    var msg = "Errore di connessione.";
    if (xhr.responseJSON && xhr.responseJSON.data) {
      msg = xhr.responseJSON.data.message || msg;
      if (xhr.responseJSON.data.error_info) msg += " (" + xhr.responseJSON.data.error_info + ")";
    } else if (xhr.responseText) {
      try {
        var r = JSON.parse(xhr.responseText);
        if (r.data && r.data.message) { msg = r.data.message; if (r.data.error_info) msg += " (" + r.data.error_info + ")"; }
      } catch(ignore) {
        if (xhr.responseText.length < 300) msg = xhr.responseText;
      }
    }
    $err.removeClass("d-none").text(msg);
  }).always(function(){
    $btn.prop("disabled", false);
  });
});

$("#formRimuoviSocialSpecialist").on("submit", function(e){
  e.preventDefault();
  if (typeof window.socSpecRimuoviAjaxUrl === "undefined" || typeof window.socSpecRimuoviNonce === "undefined") return;
  var $err = $("#rimuoviSsError");
  var $select = $("#rimuovi_ss_ids");
  var ids = $select.val();
  if (!ids || !ids.length) {
    $err.removeClass("d-none").text("Seleziona almeno un Social Specialist.");
    return;
  }
  $err.addClass("d-none").text("");
  var $btn = $(this).find("button[type=submit]");
  $btn.prop("disabled", true);
  $.post(window.socSpecRimuoviAjaxUrl, {
    rimuovi_social_specialist: 1,
    rimuovi_social_specialist_nonce: window.socSpecRimuoviNonce,
    ids: ids
  }).done(function(res){
    if (res === 0 || res === "0" || res === null || typeof res !== "object") {
      $err.removeClass("d-none").text("Risposta non valida dal server. Riprova.");
      return;
    }
    if (res && res.success) {
      var modal = bootstrap.Modal.getInstance(document.getElementById("modalRimuoviSocialSpecialist"));
      if (modal) modal.hide();
      alert(res.data && res.data.message ? res.data.message : "Social Specialist impostati in bozza.");
      window.location.reload();
    } else {
      $err.removeClass("d-none").text((res && res.data && res.data.message) ? res.data.message : "Errore durante l\'operazione.");
    }
  }).fail(function(xhr){
    var msg = "Errore di connessione.";
    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) msg = xhr.responseJSON.data.message;
    else if (xhr.responseText) { try { var r = JSON.parse(xhr.responseText); if (r.data && r.data.message) msg = r.data.message; } catch(ignore) {} }
    $err.removeClass("d-none").text(msg);
  }).always(function(){
    $btn.prop("disabled", false);
  });
});

// $("#dataDaPrev").change(function () {
//   testDataAl = $("#dataAlPrev").val(); 
//   if (testDataAl && testDataAl != "") {
//     filtraPerDataPrev();
//   } else {
//     $("#dataAlPrev").css("background-color","rgb(255, 233, 147)"); 
//   }
// });

// $("#dataAlPrev").change(function () {
//   testDataDa = $("#dataDaPrev").val(); 
//   if (testDataDa && testDataDa!= "") {
//     filtraPerDataPrev();
//   } else {
//     $("#dataDaPrev").css("background-color","rgb(255, 233, 147)"); 
//   }
// });

function filtraPerDataPrev() {
  $("#dataDaPrev").css("background-color","#fff"); 
  $("#dataAlPrev").css("background-color","#fff"); 
  //determino data da in millisecondi
  dataDaVal = $("#dataDaPrev").val();
  // dataDaArr = dataDaVal.split("-");
  // dataDaSTF = new Date(dataDaArr[2], dataDaArr[1] - 1, dataDaArr[0]);
  // dataDa = dataDaSTF.getTime();
  dataDaObj = new Date(dataDaVal);
  dataDa = dataDaObj.getTime();
  
  //determino data al in millisecondi
  dataAlVal = $("#dataAlPrev").val();
  // dataAlArr = dataAlVal.split("-");
  // dataAlSTF = new Date(dataAlArr[2], dataAlArr[1] - 1, dataAlArr[0]);
  // dataAl = dataAlSTF.getTime();
  dataAlObj = new Date(dataAlVal);
  dataAl = dataAlObj.getTime();
  
  $(".preventivo").each(function(){
    //determino data lead in millisecondi
    dataLeadText = $(this).find(".datoData").text();
    // dataLeadArr = dataLeadText.split("-");
    // dataLeadSTF = new Date(dataLeadArr[2], dataLeadArr[1] - 1, dataLeadArr[0],1,0);
    // alert(dataLeadSTF);
    dataLeadObj = new Date(dataLeadText);
    dataLead = dataLeadObj.getTime();
    
    if (dataLead >= dataDa && dataLead <= dataAl) {
      $(this).css("display", "flex");
    } else {
      $(this).css("display", "none");
    }
    // valoreDa = dataLead - dataDa;
    // valoreAl = dataAl - dataLead;
    // alert( dataLeadH + "    "+dataLead + "    " + dataDa + "    " + dataAl);
    // alert(dataLead + " _ " + dataDa + " = " + valoreDa + "     " + dataAl + " _ " + dataLead + " = "+valoreAl);
  });
}

$("#cancellaFiltriPrev").click(function(){
  $("#filtri").css("display", "none");
  $("#applicaFiltri").css("display", "flex");
  $("#nuovoContrattoBtn").css("display", "flex");
  $(".preventivo").each(function(){
    $(this).css("display","flex");
  });
});
// FINE FILTRI REVENTIVI
$("#cancellaFiltriContr").click(function(){
  $("#filtri").css("display", "none");
  $("#applicaFiltri").css("display", "flex");
  $(".contratto").each(function(){
    $(this).css("display","flex");
  });
});

// INIZIO FILTRI
$("#applicaFiltri").click(function () {
  // alert("Attivo i filtri");
  $("#filtri").css("display","flex");
  $("#applicaFiltri").css("display", "none");
  $("#nuovoContrattoBtn").css("display", "none");
  // $(".singolo-lead").each(function(){
    //   $(this).css("display","none");
    // });
  });
  
  $("#cancellaFiltri").click(function(){
    $("#filtri").css("display", "none");
    $("#applicaFiltri").css("display", "flex");
    $(".singolo-lead").each(function(){
      $(this).css("display","block");
    });
  });

function cercaNeiLead(elm,dove) {
  cercaC = $(elm).val();
  if (!cercaC || cercaC == "") {
    $(".singolo-lead").each(function () {
      $(this).removeClass("d-none");
    });
  } else {
    cerca = cercaC.toLowerCase();
    $(".singolo-lead").each(function () {
      valore = $(this).find(dove).text();
      valoreLc = valore.toLowerCase();
      result = valoreLc.match(cerca);
      // alert(result);
      if (result != null) {
        $(this).removeClass("d-none");
      } else {
        $(this).addClass("d-none");
      }
    });
  }
}

$("#elencoCampagne").change(function () {
  campagna = $("#elencoCampagne").val();
  resetValore = 0;
  $(".singolo-lead").each(function(){
    valore = $(this).find(".campagnaLeadFiltro").text();
    if (valore == campagna) {
      $(this).css("display","block");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  if (resetValore == 1) {
    $("#elencoCampagne").val("");
  }
});

$("#prevAutoreScegli").change(function () {
  autore = $("#prevAutoreScegli").val();
  $("#prevAutore").val(autore);
});

$("#elencoAgenti").change(function () {
  campagna = $("#elencoAgenti").val();
  resetValore = 0;
  $(".singolo-lead").each(function(){
    valore = $(this).find(".agenteLeadFiltro").text();
    if (valore == campagna) {
      $(this).css("display","block");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  if (resetValore == 1) {
    $("#elencoAgenti").val("");
  }
});

$("#elencoStati").change(function () {
  campagna = $("#elencoStati").val();
  resetValore = 0;
  $(".singolo-lead").each(function(){
    valore = $(this).find(".statoLeadFiltro").text();
    if (valore == campagna) {
      $(this).css("display", "block");
      resetValore = 0;
    } else {
      $(this).css("display", "none");
      resetValore = 1;
    }
  });
  if (resetValore == 1) {
    $("#elencoStati").val("");
  }
});

$("#dataDa").change(function () {
  testDataAl = $("#dataAl").val(); 
  if (testDataAl && testDataAl != "") {
    filtraPerData();
  } else {
    $("#dataAl").css("background-color","rgb(255, 233, 147)"); 
  }
});

$("#dataAl").change(function () {
  testDataDa = $("#dataDa").val(); 
  if (testDataDa && testDataDa!= "") {
    filtraPerData();
  } else {
    $("#dataDa").css("background-color","rgb(255, 233, 147)"); 
  }
});

$("#cliente").keyup(function () {
  cliente = $("#cliente").val();
  $(".singolo-lead").each(function(){
    valore = $(this).find(".nomeCliente").val();
    let position = valore.search(cliente);
    if (position >= 0) {
      $(this).css("display","block");
    } else {
      $(this).css("display", "none");
    }
  });
});
$("#cognome").keyup(function () {
  cognome = $("#cognome").val();
  $(".singolo-lead").each(function(){
    valore = $(this).find(".cognomeCliente").val();
    let position = valore.search(cognome);
    if (position >= 0) {
      $(this).css("display","block");
    } else {
      $(this).css("display", "none");
    }
  });
});

function filtraPerData() {
  $("#dataDa").css("background-color","#fff"); 
  $("#dataAl").css("background-color","#fff"); 
  //determino data da in millisecondi
  dataDaVal = $("#dataDa").val();
  // dataDaArr = dataDaVal.split("-");
  // dataDaSTF = new Date(dataDaArr[2], dataDaArr[1] - 1, dataDaArr[0]);
  // dataDa = dataDaSTF.getTime();
  dataDaObj = new Date(dataDaVal);
  dataDa = dataDaObj.getTime();
  
  //determino data al in millisecondi
  dataAlVal = $("#dataAl").val();
  // dataAlArr = dataAlVal.split("-");
  // dataAlSTF = new Date(dataAlArr[2], dataAlArr[1] - 1, dataAlArr[0]);
  // dataAl = dataAlSTF.getTime();
  dataAlObj = new Date(dataAlVal);
  dataAl = dataAlObj.getTime();
  
  $(".singolo-lead").each(function(){
    //determino data lead in millisecondi
    dataLeadText = $(this).find(".dataLeadFiltro").text();
    // dataLeadArr = dataLeadText.split("-");
    // dataLeadSTF = new Date(dataLeadArr[2], dataLeadArr[1] - 1, dataLeadArr[0],1,0);
    // alert(dataLeadSTF);
    dataLeadObj = new Date(dataLeadText);
    dataLead = dataLeadObj.getTime();
    
    if (dataLead >= dataDa && dataLead <= dataAl) {
      $(this).css("display", "block");
    } else {
      $(this).css("display", "none");
    }
    // valoreDa = dataLead - dataDa;
    // valoreAl = dataAl - dataLead;
    // alert( dataLeadH + "    "+dataLead + "    " + dataDa + "    " + dataAl);
    // alert(dataLead + " _ " + dataDa + " = " + valoreDa + "     " + dataAl + " _ " + dataLead + " = "+valoreAl);
  });
}

$("#resetFiltri").click(function(){
  $(".singolo-lead").each(function(){
    $(this).css("display","none");
    $("#elencoCampagne").val("");
    $("#elencoAgenti").val("");
    $("#elencoStati").val("");
    $("#dataDa").val("");
    $("#dataAl").val("");
  });
});

// FINE FILTRI

function cambiaStato(t, id, camp, s, ag) {
  $("#titoloLeadCambioStato").val(t);
  $("#idLeadCambioStato").val(id);
  $("#campagnaProvenienzaCambioStato").val(camp);
  $("#statoProvenienzaCambioStato").val(s);
  $("#titoloLeadInSpan").text(t);
  $("#agenteLead").val(ag);
}

function filtraPer(c) {
  $(".singolo-lead").each(function () {
    $(this).addClass("d-none");
    const campagna = $(this).find(".campagna").text();
    if (campagna == c) {
      $(this).removeClass("d-none");
    }
  });
}

function filtraPerTutte() {
  $(".singolo-lead").each(function () {
    $(this).removeClass("d-none");
  });
}

function selectFiltraCampagna() {
  $("#caricamento").removeClass('d-none');
  const campagnaScelta = $("#filtraCampagna").val();
  if (campagnaScelta && campagnaScelta !== "") {
    window.location.assign(siteBaseUrl + "/elenco-leads/?camp=" + campagnaScelta);
  } else {
    window.location.assign(siteBaseUrl + "/elenco-leads/");
  }

  // $("#nomeCampagnaFiltrata").text(campagnaScelta);
  // $(".singolo-lead").each(function () {
  //   $(this).addClass("d-none");
  //   const campagna = $(this).find(".campagna").text();
  //   if (campagna == campagnaScelta) {
  //     $(this).removeClass("d-none");
  //   }
  // });
}

function tipoCliente() {
  const tipo = $("#nuovoLeadTipoCliente").val();
  // alert(tipo);
  if (tipo == "privato") {
    $("#nuovoLeadAzienda").val("");
    $("#nuovoLeadIva").val("");
    $("#nuovoLeadAziendaIndirizzo").val("");
    $("#nuovoLeadAziendaCitta").val("");
    $("#nuovoLeadAziendaProv").val("");
    $("#nuovoLeadAziendaCap").val("");
    $("#datiReferente").removeClass("d-none");
    $("#datiPrivato").removeClass("d-none");
    $("#datiBusiness").addClass("d-none");
    $("#datiAltro").removeClass("d-none");
  }
  if (tipo == "business") {
    $("#nuovoLeadIndirizzo").val("");
    $("#nuovoLeadCitta").val("");
    $("#nuovoLeadProv").val("");
    $("#nuovoLeadCap").val("");
    $("#nuovoLeadCf").val("");
    $("#datiReferente").removeClass("d-none");
    $("#datiPrivato").addClass("d-none");
    $("#datiBusiness").removeClass("d-none");
    $("#datiAltro").removeClass("d-none");
  }
}

$("#modificaCampagna").change(function () {
  valore = $("#modificaCampagna").val();
  $("#campagnaModificaLead").val(valore);
});

function gestisciElenco(box, elenco, elm, classOK, classNO) {
  if ($(elm).hasClass(classOK)) {
    $(elm).removeClass(classOK);
    $(elm).addClass(classNO);
  } else {
    $(elm).removeClass(classNO);
    $(elm).addClass(classOK);
  }
  $(elenco).val("");
  nuovoElenco = "";
  classCerca = "." + classOK;
  $(box).find(classCerca).each(function () {
    testo = $(this).text();
    if (nuovoElenco == "") {
      nuovoElenco = testo;
    } else {
      nuovoElenco += "|" + testo;
    }
  });
  $(elenco).val(nuovoElenco);
}
// UI modifica campagna
function aggiornaStati() {
  // titoli
  $("#StConfTitolo_Completo").val("");
  nuovoElencoTit = "";
  $(".statoTit").each(function () {
    titolo = $(this).text();
    if (nuovoElencoTit == "") {
      nuovoElencoTit = titolo;
    } else {
      nuovoElencoTit += "|" + titolo;
    }
  });
  $("#StConfTitolo_Completo").val(nuovoElencoTit);
  // alert(nuovoElencoTit);
  // attivi
  $("#StConfAttivo_Completo").val("");
  nuovoElencoAttivi = "";
  $(".statoAttivo").each(function () {
    attivo = $(this).val();
    // evidenzio la tr
    if (attivo == 's') {
      $(this).parentsUntil("tbody").addClass("bg-ev-giallo");
    } else {
      $(this).parentsUntil("tbody").removeClass("bg-ev-giallo");
    }
    if (nuovoElencoAttivi == "") {
      nuovoElencoAttivi = attivo;
    } else {
      nuovoElencoAttivi += "|" + attivo;
    }
  });
  $("#StConfAttivo_Completo").val(nuovoElencoAttivi);
  // email al gestore
  $("#StConfEN_Completo").val("");
  nuovoElencoeg = "";
  $(".statoEmailGestore").each(function () {
    emGest = $(this).val();
    if (nuovoElencoeg == "") {
      nuovoElencoeg = emGest;
    } else {
      nuovoElencoeg += "|" + emGest;
    }
  });
  $("#StConfEN_Completo").val(nuovoElencoeg);
  // email al partner
  $("#StConfER_Completo").val("");
  nuovoElencoer = "";
  $(".statoEmailPartner").each(function () {
    emRes = $(this).val();
    if (nuovoElencoer == "") {
      nuovoElencoer = emRes;
    } else {
      nuovoElencoer += "|" + emRes;
    }
  });
  $("#StConfER_Completo").val(nuovoElencoer);
  // email al agente
  $("#StConfAg_Completo").val("");
  nuovoElencoeag = "";
  $(".statoEmailAgente").each(function () {
    emAge = $(this).val();
    if (nuovoElencoeag == "") {
      nuovoElencoeag = emAge;
    } else {
      nuovoElencoeag += "|" + emAge;
    }
  });
  $("#StConfAg_Completo").val(nuovoElencoeag);
  // email al cliente
  $("#StConfEC_Completo").val("");
  nuovoElencoeCli = "";
  $(".statoEmailCliente").each(function () {
    emCli = $(this).val();
    if (nuovoElencoeCli == "") {
      nuovoElencoeCli = emCli;
    } else {
      nuovoElencoeCli += "|" + emCli;
    }
  });
  $("#StConfEC_Completo").val(nuovoElencoeCli);
  // email a email personalizzate
  $("#StConfEAlt_Completo").val("");
  nuovoEmailPers = "";
  $(".statoEmailPers").each(function () {
    emPers = $(this).val();
    if (nuovoEmailPers == "") {
      nuovoEmailPers = emPers;
    } else {
      nuovoEmailPers += "|" + emPers;
    }
  });
  $("#StConfEAlt_Completo").val(nuovoEmailPers);
  // elenco email personalizzate
  $("#StConfElenchiEAlt_Completo").val("");
  nuovoElencoePers = "";
  $(".statoElencoEmail").each(function () {
    emElencoPers = $(this).val();
    if (nuovoElencoePers == "") {
      nuovoElencoePers = emElencoPers;
    } else {
      nuovoElencoePers += "|" + emElencoPers;
    }
  });
  $("#StConfElenchiEAlt_Completo").val(nuovoElencoePers);
  $("#btnRegGrigio").addClass("d-none");
  $("#btnRegVerde").removeClass("d-none");
}

function modificaLead(id) {
  //   alert(idLead);
  // ID
  const idLead = $(id).find(".idLead").text();
  $("#idModificaLead").val(idLead);
  //statoModificaLead
  const statoLead = $(id).find(".statoLead").text();
  $("#statoModificaLead").val(statoLead);
  //campagnaModificaLead;
  const campagnaLead = $(id).find(".campagna").text();
  $("#campagnaModificaLead").val(campagnaLead);
  //nomeCampagnaModificaLead;
  const nomeCampagnaLead = $(id).find(".nomeCampagna").text();
  $("#campagnaAttuale").text(nomeCampagnaLead);
  //titolo
  const titoloLead = $(id).find(".descrPostTitle").text();
  $("#titoloModificaLead").val(titoloLead);
  //nomeCliModificaLead
  const nomeCliLead = $(id).find(".nomeCli").text();
  $("#nomeCliModificaLead").val(nomeCliLead);
  //cognomeCliModificaLead
  const cognomeCliLead = $(id).find(".cognomeCli").text();
  $("#cognomeCliModificaLead").val(cognomeCliLead);
  //indirizzoCliModificaLead
  const indirizzoCliLead = $(id).find(".indirizzoCli").text();
  $("#indirizzoCliModificaLead").val(indirizzoCliLead);
  //cittaCliModificaLead
  const cittaCliLead = $(id).find(".cittaCli").text();
  $("#cittaCliModificaLead").val(cittaCliLead);
  //provCliModificaLead
  const provCliLead = $(id).find(".provCli").text();
  $("#provCliModificaLead").val(provCliLead);
  //capCliModificaLead
  const capCliLead = $(id).find(".capCli").text();
  $("#capCliModificaLead").val(capCliLead);
  //telCliModificaLead
  const telCliLead = $(id).find(".telCli").text();
  $("#telCliModificaLead").val(telCliLead);
  //emailCliModificaLead
  const emailCliLead = $(id).find(".emailCli").text();
  $("#emailCliModificaLead").val(emailCliLead);
  //codDestCliModificaLead
  const codDestCliLead = $(id).find(".codDestCliente").text();
  $("#CodiceDestinatarioModificaLead").val(codDestCliLead);
  //pecCliModificaLead
  const pecCliLead = $(id).find(".pecCliente").text();
  $("#PECModificaLead").val(pecCliLead);
  //cfCliModificaLead
  const cfCliLead = $(id).find(".cfCli").text();
  $("#cfCliModificaLead").val(cfCliLead);
  //nomeAziendaModificaLead
  const nomeAzi = $(id).find(".nomeAzi").text();
  $("#nomeAziendaModificaLead").val(nomeAzi);
  //ivaAziendaModificaLead
  const ivaAzi = $(id).find(".ivaAzi").text();
  $("#ivaAziendaModificaLead").val(ivaAzi);
  //indirizzoAziendaModificaLeadAzienda
  const sedeAzi = $(id).find(".sedeAzi").text();
  $("#indirizzoAziendaModificaLeadAzienda").val(sedeAzi);
  //cittaAziendaModificaLeadAzienda
  const cittaAzi = $(id).find(".cittaAzi").text();
  $("#cittaAziendaModificaLeadAzienda").val(cittaAzi);
  //provAziendaModificaLeadAzienda
  const provAzi = $(id).find(".provAzi").text();
  $("#provAziendaModificaLeadAzienda").val(provAzi);
  //capAziendaModificaLeadAzienda
  const capAzi = $(id).find(".capAzi").text();
  $("#capAziendaModificaLeadAzienda").val(capAzi);
  //noteAziendaModificaLead
  const noteLead = $(id).find(".notaLead").text();
  $("#noteAziendaModificaLead").val(noteLead);
}

function modificaLeadPlancia(id) {
  //   alert(idLead);
  // ID
  const idLead = $(id).find(".idLead").val();
  $("#idModificaLead").val(idLead);
  //statoModificaLead
  const statoLead = $(id).find(".statoLead").val();
  $("#statoModificaLead").val(statoLead);
  $("#statoAttuale").text(statoLead);
  //campagnaModificaLead;
  const campagnaLead = $(id).find(".campagnaLead").val();
  $("#campagnaModificaLead").val(campagnaLead);
  //IDcampagnaModificaLead;
  const campagnaIdLead = $(id).find(".campagna").text();
  $("#campagnaIdModificaLead").val(campagnaIdLead);
  //titolo
  const titoloLead = $(id).find(".titolo").val();
  $("#titoloModificaLead").val(titoloLead);
  //nomeCliModificaLead
  const nomeCliLead = $(id).find(".nomeCliente").val();
  $("#nomeCliModificaLead").val(nomeCliLead);
  //cognomeCliModificaLead
  const cognomeCliLead = $(id).find(".cognomeCliente").val();
  $("#cognomeCliModificaLead").val(cognomeCliLead);
  //indirizzoCliModificaLead
  const indirizzoCliLead = $(id).find(".indirizzoCliente").val();
  $("#indirizzoCliModificaLead").val(indirizzoCliLead);
  //cittaCliModificaLead
  const cittaCliLead = $(id).find(".cittaCliente").val();
  $("#cittaCliModificaLead").val(cittaCliLead);
  //provCliModificaLead
  const provCliLead = $(id).find(".provCliente").val();
  $("#provCliModificaLead").val(provCliLead);
  //capCliModificaLead
  const capCliLead = $(id).find(".capCliente").val();
  $("#capCliModificaLead").val(capCliLead);
  //telCliModificaLead
  const telCliLead = $(id).find(".telCliente").val();
  $("#telCliModificaLead").val(telCliLead);
  //emailCliModificaLead
  const emailCliLead = $(id).find(".emailCliente").val();
  $("#emailCliModificaLead").val(emailCliLead);
  ////////////////////////////////////////////////////////////////////////////////////////
  //codDestCliModificaLead
  const codDestCliLead = $(id).find(".codDestCliente").val();
  $("#CodiceDestinatarioModificaLead").val(codDestCliLead);
  //pecCliModificaLead
  const pecCliLead = $(id).find(".pecCliente").val();
  $("#PECModificaLead").val(pecCliLead);
  /////////////////////////////////////////////////////////////////////////////////////////////////
  //cfCliModificaLead
  const cfCliLead = $(id).find(".cfCliente").val();
  $("#cfCliModificaLead").val(cfCliLead);
  //nomeAziendaModificaLead
  const nomeAzi = $(id).find(".nomeAziendaCliente").val();
  $("#nomeAziendaModificaLead").val(nomeAzi);
  //settoreAziendaCliente
  const settoreAziendaCliente = $(id).find(".settoreAziendaCliente").val();
  $("#settoreAziendaModificaLead").val(settoreAziendaCliente);
  //ivaAziendaModificaLead
  const ivaAzi = $(id).find(".ivaAziendaCliente").val();
  $("#ivaAziendaModificaLead").val(ivaAzi);
  //indirizzoAziendaModificaLeadAzienda
  const sedeAzi = $(id).find(".indirizzoAziendaCliente").val();
  $("#indirizzoAziendaModificaLeadAzienda").val(sedeAzi);
  //cittaAziendaModificaLeadAzienda
  const cittaAzi = $(id).find(".cittaAziendaCliente").val();
  $("#cittaAziendaModificaLeadAzienda").val(cittaAzi);
  //provAziendaModificaLeadAzienda
  const provAzi = $(id).find(".provAziendaCliente").val();
  $("#provAziendaModificaLeadAzienda").val(provAzi);
  //capAziendaModificaLeadAzienda
  const capAzi = $(id).find(".capAziendaCliente").val();
  $("#capAziendaModificaLeadAzienda").val(capAzi);
  //NOTACLIENTE
  const notaCliente = $(id).find(".noteLead").val();
  $("#notaClienteMod").val(notaCliente);
  //NOTAGESTORE
  const notaGestore = $(id).find(".notaGestore").val();
  $("#notaGestoreMod").val(notaGestore);
  //NOTAGReseller
  const notaReseller = $(id).find(".notaReseller").val();
  $("#notaResellerMod").val(notaReseller);
  //NOTAGAgente
  const notaAgente = $(id).find(".notaAgente").val();
  $("#notaAgenteMod").val(notaAgente);
}

function nuovoAggiungiListino() {
  listino = $("#scegliNuovoProdottoListino").val();
  attuali = $("#nuovoProdottoListino").val();
  if (attuali == "") {
    $("#nuovoProdottoListino").val(listino);
  } else {
    $("#nuovoProdottoListino").val(attuali+","+listino);
  }
}

function eliminaLead(tit, id) {
  // alert(tit+" - "+id);
  $("#titoloLeadEliminaInSpan").text(tit);
  $("#titoloLeadElimina").val(tit);
  $("#idLeadElimina").val(id);
}

$("#scegliCampagna").change(function () {
  nuovoID = $("#scegliCampagna").val(); 
  if (nuovoID && nuovoID!= "") {
    $("#campagnaIdModificaLead").val(nuovoID); 
    $("#avvisoCambioCamp").removeClass("d-none"); 
  }
});

function verificaObbl() {
  verifica = 0;
  $(".campo[required]").each(function () {
    valore = $(this).val();
    if (valore == "") {
      verifica++;
    }
  });
  if (verifica > 0) {
    $("#btn-ok").removeClass("d-none");
    $("#btn-no").addClass("d-none");
  }
  alert(verifica);
}

function resAgeScegli(q) {
  $("#listaResScegli").val("");
  listaResScegli = "";
  $(".selRes").each(function () {
    valore = $(this).val();
    if (valore != "") {
      listaResScegli+=valore+"|";
      // alert($(this).val());
    } else {
      // alert($(this).val());
      $(this).parents(".bloccoResellerAgenti").find(".selAge").each(function () {
        // alert($(this).val(""));
        $(this).val("");
      });
    }
  });
  listaResScegliTot = listaResScegli.length;
  listaResScegliPulita = listaResScegli.slice(0, listaResScegliTot - 1);
  jQuery("#listaResScegli").val(listaResScegliPulita);
  
  $("#listaAgeScegli").val("");
  listaAgeScegli = "";
  $(".selAge").each(function () {
    valore = $(this).val();
    if (valore != "") {
      listaAgeScegli+=valore+"|";
    }
  });
  listaAgeScegliTot = listaAgeScegli.length;
  listaAgeScegliPulita = listaAgeScegli.slice(0, listaAgeScegliTot - 1);
  jQuery("#listaAgeScegli").val(listaAgeScegliPulita);
}

$("#btn-check-outlined").click(function () {
  alert($("#btn-check-outlined").val());
});
$("#flexSwitchCheckDefault").click(function () {
  alert($("#flexSwitchCheckDefault").val());
});

function kliModifica(kli) {
  // alert(kli);
  cliente = "#modKli_" + kli;
  $(cliente).toggle();
}
function kliModChiudi(kli) {
  cliente = "#modKli_" + kli;
  $(cliente).toggle();
  // alert(kli);
  // $(kli).find(".modKli").toggle();
}
function emittModifica(emitt) {
  cliente = "#modEmitt_" + emitt;
  $(cliente).toggle();
}
function emittModChiudi(emitt) {
  cliente = "#modEmitt_" + emitt;
  $(cliente).toggle();
}

function prevNuovo(kli) {
  cliente = "#prevNuovo_" + kli;
  $(cliente).toggle();
}

function elencoPrev(kli) {
  cliente = "#elencoPrev_" + kli;
  $(cliente).toggle();
}
function elencoContr(kli) {
  cliente = "#elencoContr_" + kli;
  $(cliente).toggle();
}

function calcolaTotali() {
  // RESET PREZZO SENZA E CON IVA
  prezzoSIva = 0;
  // prezzoCIva = 0;// deve diventare SOLO IVA
  prezzoIva = 0;// 
  var scontoProdottiTotale = 0; // somma degli sconti applicati per singolo prodotto
  var totaleImponibile = 0; // totale preventivo senza alcuno sconto
  prevSconto = $("#prevSconto").val();
  // alert(prevSconto);
  // PREZZO PRODOTTO
  $(".singoloProdotto").each(function () {
    //trasf in Num prezzo prod
    prezzoProdSIva = $(this).find(".prodPrezzo").text(); // PREZZO EL PRODOTTO SENZA IVA
    prezzoProdSIva = prezzoProdSIva.replace(",", "."); //PREZZO PRODOTTO CON PUNTO INVECE DI VIRGOLA X CALCOLI
    prezzoProdSIvaNum = Number(prezzoProdSIva); // PR4EZZO PRODOTTO TARSFORMATO IN NUMERO PER CALCOLI
    // trasf in Nume qta prod
    qtaProd = $(this).find(".prodQta").val(); // QUANTITÀ PRODOTTO
    qtaProdNum = Number(qtaProd); // QUANTITÀ PRODOTTO TARSFORMATA IN NUMERO PER CALCOLI
    // prezzo x qta
    prezzoProdSIvaNum = prezzoProdSIvaNum * qtaProdNum; //PREZZO DEL PRODOTTO SENZA IVA X QUANTITÀ
    var prezzoRigaPrimaSconto = prezzoProdSIvaNum; // totale riga prima dello sconto
    totaleImponibile += prezzoRigaPrimaSconto; // totale senza sconti
    //calcolo il prezzo del prodotto se esiste lo sconto
    prodSconto = $(this).find(".prodSconto").val();
    if (prodSconto && prodSconto != "" && prodSconto > 0 && prodSconto != "0") {
      prodScontoNum = Number(prodSconto);
      prodScontoTipo = $(this).find(".prodTipoSconto").val();
      if (prodScontoTipo == "perc") {
        prezzoProdSIvaNum = prezzoProdSIvaNum - ((prezzoProdSIvaNum/100)*prodScontoNum);
      } else {
        prezzoProdSIvaNum = prezzoProdSIvaNum - prodScontoNum;
      }
      scontoProdottiTotale += (prezzoRigaPrimaSconto - prezzoProdSIvaNum);
    }
    //////////////////////////////////////////////////////////
    // applicare lo sconto se presente, e se nn c'è sconto tot
    ////////////////////////////
    ///////////////////////////
    //QUELLO CHE SEGUE È PER GLI SCONTI PRODOTTO CHE PER ORA VANNO IGNORATI
    // if (prevSconto && prevSconto != '' && prevSconto>0 && prevSconto !="0") {// SE LO SCONTO TOTALE è PRESENTE, IGNORE LO SCONTO PER PRODOTTO
    //   // alert("sconto totale presente, ignorare gli sconti per prodotto");
    // } else {
    //   // alert("sconto totale NON presente, calcolo gli sconti per prodotto");
    //   sconto = $(this).find(".prodSconto").val();
    //   if (sconto && sconto != "" && sconto > 0 && sconto != "0") {
    //     //trasf sconto in un Num
    //     scontoNum = Number(sconto);
    //     // verifico se lo sconto è in euro o percentuale
    //     tipoSconto = $(this).find(".prodTipoSconto").val();
    //     if (tipoSconto == "perc") {
    //       prezzoProdSIvaNum = prezzoProdSIvaNum - ((prezzoProdSIvaNum/100)*scontoNum);
    //     } else {
    //       prezzoProdSIvaNum = prezzoProdSIvaNum - scontoNum;
    //     }
    //   }
    // }
    ////////////////////////////
    ////////////////////////////
    // lo sommo al tot
    //PREZZO TOTALE DEL PREVENTIVO SENZA IVA
    prezzoSIva = prezzoSIva + prezzoProdSIvaNum;
    prezzoSIvaString = prezzoSIva.toString();
    prezzoTotPrev = prezzoSIvaString;
    prezzoSIvaPunto = prezzoSIvaString.replace(".", ",");
    $("#prezzoTotPrev").text(Number(prezzoSIva).toFixed(2).toString().replace(".", ","));
    // IVA
    //trasf iva prod in Num
    prezzoIvaProd = $(this).find(".prodIva").val(); // l'aliquota è personalizzata per ogni prodotto
    // alert("iva prod = " + prezzoIvaProd);
    prezzoIvaProd = prezzoIvaProd.replace(",", ".");
    prezzoIvaProdNum = Number(prezzoIvaProd); //  questa è l'iva trasformata in numero utilizzabile per operazioni
    // calcolo solo l'iva del prodotto
    prezzoProdIva = (prezzoProdSIvaNum / 100) * prezzoIvaProdNum; // calcolo solo valore iva
    // arrotondo...
    prezzoProdIva = prezzoProdIva.toFixed(2);
    // trasformo in Num
    prezzoProdIva = Number(prezzoProdIva);
    // alert("prezzoProdIva = " + prezzoProdIva);
    // lo sommo al totale
    prezzoIva = prezzoIva + prezzoProdIva; //SOLO IVA
  }); // fine ciclo prodotti
  // alert("prezzoIva = " + prezzoIva);
  // LO SCONT SEPARATAMENTE SU IVA E SU TOTALE
  prevTipoSconto = $("#prevTipoSconto").val();
  prevSconto = Number(prevSconto);
  var scontoPreventivoAmount = 0;
  if (prevSconto && prevSconto > 0) {
    if (prevTipoSconto == 'perc') {
      scontoPreventivoAmount = (prezzoSIva * prevSconto) / 100;
    } else {
      scontoPreventivoAmount = prevSconto;
    }
  }
  var totaleSconti = scontoProdottiTotale + scontoPreventivoAmount;
  if ($("#totaleImponibilePrev").length) {
    var totImpStr = totaleImponibile.toFixed(2).toString().replace(".", ",");
    $("#totaleImponibilePrev").text(totImpStr);
  }
  if ($("#scontoTotPrev").length) {
    var scontoPrevStr = totaleSconti.toFixed(2).toString().replace(".", ",");
    $("#scontoTotPrev").text(scontoPrevStr);
  }
  if (totaleSconti <= 0) {
    $("#totaleImponibilePrev").closest("tr").addClass("d-none");
    $("#scontoTotPrev").closest("tr").addClass("d-none");
  } else {
    $("#totaleImponibilePrev").closest("tr").removeClass("d-none");
    $("#scontoTotPrev").closest("tr").removeClass("d-none");
  }
  if (prevTipoSconto == 'perc') {
    // prezzoDef = prezzoCIva-((prezzoCIva * prevSconto) / 100);
    prezzoSIva = prezzoSIva - ((prezzoSIva * prevSconto) / 100);
    prezzoIva = prezzoIva - ((prezzoIva * prevSconto) / 100);
  }
  if (prevTipoSconto == 'euro') {
    prezzoSIva = prezzoSIva - prevSconto;
    // prezzoIva = prezzoSIva * 0.22;
    // alert("sconto in euro: "+prezzoIva+" = " + prezzoIva + " - " + prevSconto);
    // prezzoDef = prezzoCIva - prevSconto;
  }
  // alert(prevSconto);
  //scrivo il prezzo senza IVA
  // prezzoSIvaString = prezzoSIvaString.toFixed(2);
  prezzoConIva = prezzoSIva + prezzoIva;//// CALCOLO SUBITO IL PREZZO CON IVA PER DOPO
  prezzoSIva = prezzoSIva.toFixed(2);
  prezzoSIvaString = prezzoSIva.toString();
  prezzoSIvaPuntoConSconto = prezzoSIvaString.replace(".", ",");
  $("#prezzoSenzaIva").val(prezzoSIvaPuntoConSconto);
  //scrivo l'IVA
  soloIva = prezzoIva;
  soloIva = soloIva.toFixed(2);
  soloIvaString = soloIva.toString();
  soloIvaPunto = soloIvaString.replace(".", ",");
  $("#prezzoConIva").val(soloIvaPunto);
  //calcolo il prezzo con eventuale sconto
  
  
  prezzoConIva = prezzoConIva.toFixed(2);
  prezzoConIvaString = prezzoConIva.toString();
  prezzoConIvaPunto = prezzoConIvaString.replace(".", ",");

  $("#prezzoDef").text(prezzoConIvaPunto);
  $("#prezzoDfPrint").text(prezzoConIvaPunto+" €");
  $("#prezzoIvaPrint").text(soloIvaPunto + " €");
  // aggiungo i totali al btnGeneraPdf (sempre, così il PDF riceve i valori calcolati)
  if ($("#btnGeneraPdf").length) {
    hrfAttuale = $("#btnGeneraPdf").attr("href") || "";
    var sep = hrfAttuale.indexOf("?") !== -1 ? "&" : "?";
    hrfAttuale += sep + "prezzoSIva=" + encodeURIComponent(String(prezzoSIva).replace(",", ".")) +
      "&prezzoTotPrev=" + encodeURIComponent(String(prezzoTotPrev).replace(",", ".")) +
      "&prezzoIva=" + encodeURIComponent(String(prezzoIva).replace(",", ".")) +
      "&prezzoConIva=" + encodeURIComponent(String(prezzoConIva).replace(",", ".")) +
      "&prevSconto=" + encodeURIComponent(String(prevSconto).replace(",", ".")) +
      "&prevTipoSconto=" + encodeURIComponent(prevTipoSconto || "") +
      "&totaleImponibile=" + encodeURIComponent(String(totaleImponibile).replace(",", ".")) +
      "&totaleSconti=" + encodeURIComponent(String(totaleSconti).replace(",", "."));
    $("#btnGeneraPdf").attr("href", hrfAttuale);
  }
}


$("#prodAggiungi").click(function () {
  attualiProd = $("#prevElencoProd").val();
  attualiList = $("#prevListRifProd").val();
  attualiQtaProd = $("#prevElencoQtaProd").val();
  attualiIvaProd = $("#prevElencoIvaProd").val();
  attualiScontiProd = $("#prevElencoScontoProd").val();
  attualiTipoScontiProd = $("#prevElencoTipoScontoProd").val();
  nuovoProd = $("#prodAppoId").val();
  nuovoProdArray = nuovoProd.split(",");
  nuovoProdArrayTot = nuovoProdArray.length;
  // alert("attuali prod: " + attualiProd + "x " + nuovoProdArrayTot);
  nuovoList = $("#prevListino").val();
  if (attualiProd != "") {
    // alert("ci sono prods, aggiungo: "+nuovoProd);
    attualiProd += "," + nuovoProd;
    attualiList += "," + nuovoList;
    for (let pr = 0; pr < nuovoProdArrayTot;pr++) {
      attualiQtaProd += ",1";
      attualiIvaProd += ",22";
      attualiScontiProd += ",0";
      attualiTipoScontiProd += ",perc";
    }
  } else {
    // alert("NON ci sono prods, aggiungo: "+nuovoProd);
    attualiProd = nuovoProd;
    attualiList = nuovoList;
    for (let pr = 0; pr < nuovoProdArrayTot; pr++) {
      if (pr == 0) {
        attualiQtaProd += "1";
        attualiIvaProd += "22";
        attualiScontiProd += "0";
        attualiTipoScontiProd += "perc";
      } else {
        attualiQtaProd += ",1";
        attualiIvaProd += ",22";
        attualiScontiProd += ",0";
        attualiTipoScontiProd += ",perc";
      }
    }
  }
  // alert("exit");
  $("#prevElencoProd").val(attualiProd);
  $("#prevListRifProd").val(attualiList);
  $("#prevElencoQtaProd").val(attualiQtaProd);
  $("#prevElencoIvaProd").val(attualiIvaProd);
  $("#prevElencoScontoProd").val(attualiScontiProd);
  $("#prevElencoTipoScontoProd").val(attualiTipoScontiProd);
  // alert("aggiungi a: "+attualiProd);
});
// QUESTA FUNZIONE È STATA SISTEMATA __________OK

function scegliKlixLead(elm, ID) {
  // alert(elm + " " + ID);
  $("#KliIDxLead").val(ID);
  $(".btnKli").each(function(){
    $(this).removeClass("testo-verde");
    $(this).addClass("d-none");
  });
  $(elm).addClass("testo-verde");
  $(elm).removeClass("d-none");
}

function cercaCerca(elm, riga, dove) { 
  // inputCerca = "input[name='" + campoCerca + "']";
  cercaNc = $(elm).val();
  $(elm).siblings().val("");
  if (!cercaNc || cercaNc == "") {
    // alert("vuoto");
    $(riga).each(function(){
      $(this).removeClass("d-none");
    });
  } else {
    // alert(cercaNc);
    cerca = cercaNc.toLowerCase();
    $(riga).each(function(){
      valore = $(this).find(dove).text();
      valoreLc = valore.toLowerCase();
      result = valoreLc.match(cerca);
      // alert(result);
      if (result != null) {
        $(this).removeClass("d-none");
      } else {
        $(this).addClass("d-none");
      }
    });
  }
 
}
function cercaCercaReset(riga) { 
    $(riga).each(function(){
        $(this).removeClass("d-none");
    });
}

function filtriSocSpecApplica() {
  var risorsaArr = $("#filtroSocSpecRisorsa").val();
  var meseArr = $("#filtroSocSpecMese").val();
  var annoArr = $("#filtroSocSpecAnno").val();
  var brandArr = $("#filtroSocSpecBrand").val();
  if (!Array.isArray(risorsaArr)) { risorsaArr = risorsaArr ? [risorsaArr] : []; }
  if (!Array.isArray(meseArr)) { meseArr = meseArr ? [meseArr] : []; }
  if (!Array.isArray(annoArr)) { annoArr = annoArr ? [annoArr] : []; }
  if (!Array.isArray(brandArr)) { brandArr = brandArr ? [brandArr] : []; }
  var filtroRisorsa = risorsaArr.length === 0 || (risorsaArr.length === 1 && risorsaArr[0] === "");
  var filtroMese = meseArr.length === 0 || (meseArr.length === 1 && meseArr[0] === "");
  var filtroAnno = annoArr.length === 0 || (annoArr.length === 1 && annoArr[0] === "");
  var filtroBrand = brandArr.length === 0 || (brandArr.length === 1 && brandArr[0] === "");
  var classificaAttiva = $("#btnClassificaSocSpec").length && $("#btnClassificaSocSpec").hasClass("bottoncino-rosso");
  var $totali = $(".soc-spec-row-totale");
  var $dettaglio = $(".soc-spec-row").not(".soc-spec-row-totale");

  if (classificaAttiva) {
    $dettaglio.addClass("d-none").css("display", "none");
    $totali.each(function () {
      var rowRisorsa = $(this).attr("data-risorsa") || "";
      var rowBrand = $(this).attr("data-brand") || "";
      var okRisorsa = filtroRisorsa || risorsaArr.indexOf(rowRisorsa) !== -1;
      var okBrand = filtroBrand || brandArr.indexOf(rowBrand) !== -1;
      if (okRisorsa && okBrand) {
        $(this).removeClass("d-none").css("display", "table-row");
      } else {
        $(this).addClass("d-none").css("display", "none");
      }
    });
  } else {
    $totali.addClass("d-none").css("display", "none");
    $dettaglio.each(function () {
      var rowRisorsa = $(this).attr("data-risorsa") || "";
      var rowMese = $(this).attr("data-mese") || "";
      var rowAnno = $(this).attr("data-anno") || "";
      var rowBrand = $(this).attr("data-brand") || "";
      var okRisorsa = filtroRisorsa || risorsaArr.indexOf(rowRisorsa) !== -1;
      var okMese = filtroMese || meseArr.indexOf(rowMese) !== -1;
      var okAnno = filtroAnno || annoArr.indexOf(rowAnno) !== -1;
      var okBrand = filtroBrand || brandArr.indexOf(rowBrand) !== -1;
      if (okRisorsa && okMese && okAnno && okBrand) {
        $(this).removeClass("d-none").css("display", "table-row");
      } else {
        $(this).addClass("d-none").css("display", "none");
      }
    });
  }
}

function filtriReset(classe,elm) { 
    $(classe).each(function () {
      $(this).val("");
    });
  $(elm).each(function () {
    $(this).removeClass("d-none");
  });
}

// Funzione generica per toggle con effetto tendina
  function toggleContenuto(contenitoreSelector, bottoneElement) {
    var contenitore = jQuery(contenitoreSelector);
    var btnIcon = jQuery(bottoneElement).find("i");
    
    if (contenitore.is(":visible")) {
      // Se è visibile, lo chiudo
      contenitore.slideUp(300, function() {
        if (jQuery(this).hasClass("d-flex")) {
          jQuery(this).removeClass("d-flex");
        }
      });
      // Ruoto il bottone di 180 gradi antiorario
      btnIcon.css({
        "transform": "rotate(-180deg)",
        "transition": "transform 0.8s ease"
      });
    } else {
      // Se è nascosto, lo apro
      if (contenitore.hasClass("d-flex") || contenitoreSelector === "#box-filtri") {
        contenitore.addClass("d-flex").slideDown(300);
      } else {
        contenitore.slideDown(300);
      }
      // Riporto il bottone alla posizione originale
      btnIcon.css({
        "transform": "rotate(0deg)",
        "transition": "transform 0.8s ease"
      });
    }
  }

function movCollegati(code) {
  $(".mov").each(function () {
    codice = $(this).find(".codice").text();
    if (codice == code) {
      $(this).find(".movSelezione").removeClass("d-none");
      $(this).removeClass("d-none");
      attiva = 1;
    } else {
      $(this).addClass("d-none");
    }
  });
}

function selezionaMovVisibili() {
  $(".mov").each(function () {
    if (!$(this).hasClass("d-none")) {
      $(this).find(".movSelezione").prop("checked", true);
    }
  });
  selezionaMov();
}

function deselezionaTutti() {
  $(".mov").each(function () {
    $(this).find(".movSelezione").prop("checked", false);
  });
  selezionaMov();
}

function selezionaMov() {
  selezionati = "";
  $(".mov").each(function () {
    if ($(this).find(".movSelezione").prop("checked")==true) {
      codice = $(this).find(".movSelezione").val();
      if (selezionati == "") {
        selezionati = codice;
      } else {
        selezionati += "," + codice;
      }
    }
  });
  if (selezionati != "") {
    $("#modificaSoloQuestiMov").val(selezionati);
    $("#movCollegati").removeClass("d-none");
  } else {
    $("#modificaSoloQuestiMov").val("");
    $("#movCollegati").addClass("d-none");
  }
}

function trasformaInKli(kli,ID) {
  $("#qualeLeadKliEsistente").val(ID);
  $("#qualeLeadKliNuovo").val(ID);
  const kkliTipo = $(kli).find(".tipoKli").text();
  if (kkliTipo == "business") {
    $("#kkliTipo").val("azienda");
  } else {
    $("#kkliTipo").val("privato");
  }
  const kkliNome = $(kli).find(".nomeCli").text();
  $("#kkliNome").val(kkliNome);
  const kkliCognome = $(kli).find(".cognomeCli").text();
  $("#kkliCognome").val(kkliCognome);
  const kkliEmail = $(kli).find(".emailCli").text();
  $("#kkliEmail").val(kkliEmail);
  const kkliTelefono = $(kli).find(".telCli").text();
  $("#kkliTelefono").val(kkliTelefono);
  //cod dest
  const kkliCodDestCliente = $(kli).find(".codDestCliente").text();
  $("#kkliCodiceDestinatario").val(kkliCodDestCliente);
  // pec
  const kklipecCliente = $(kli).find(".pecCliente").text();
  $("#kkliPEC").val(kklipecCliente);
  const kkliCf = $(kli).find(".telCli").text();
  $("#kkliCf").val(kkliCf);
  const kkliPrivIndirizzo = $(kli).find(".indirizzoCli").text();
  $("#kkliPrivIndirizzo").val(kkliPrivIndirizzo);
  const kkliPrivCitta = $(kli).find(".cittaCli").text();
  $("#kkliPrivCitta").val(kkliPrivCitta);
  const kkliPrivProv = $(kli).find(".provCli").text();
  $("#kkliPrivProv").val(kkliPrivProv);
  const kkliPrivCap = $(kli).find(".capCli").text();
  $("#kkliPrivCap").val(kkliPrivCap);
  const kkliAziendaNome = $(kli).find(".nomeAzi").text();
  $("#kkliAziendaNome").val(kkliAziendaNome);
  const kkliAziendaPiva = $(kli).find(".ivaAzi").text();
  $("#kkliAziendaPiva").val(kkliAziendaPiva);
  const kkliAziendaSettore = $(kli).find(".settoreAzi").text();
  $("#kkliAziendaSettore").val(kkliAziendaSettore);
  const kkliAziendaIndirizzo = $(kli).find(".sedeAzi").text();
  $("#kkliAziendaIndirizzo").val(kkliAziendaIndirizzo);
  const kkliAziendaCitta = $(kli).find(".cittaAzi").text();
  $("#kkliAziendaCitta").val(kkliAziendaCitta);
  const kkliAziendaProv = $(kli).find(".provAzi").text();
  $("#kkliAziendaProv").val(kkliAziendaProv);
  const kkliAziendaCap = $(kli).find(".capAzi").text();
  $("#kkliAziendaCap").val(kkliAziendaCap);
}

$("#contrattoStato").change(function () {
  $("#cambiaStatoContratto").toggle();
});

$("#CambiaModPagamento").change(function () {
  $("#cambiaMetPagContratto").css("display", "block");
  var selectElement = document.getElementById("CambiaModPagamento");
  var indiceSelezionato = selectElement.selectedIndex;
  var valoreSelezionato = selectElement.options[indiceSelezionato].value;
  var testoSelezionato = selectElement.options[indiceSelezionato].text;
  $("#contrattoCambiaPagMetID").val(valoreSelezionato);
  $("#contrattoCambiaPagMetNome").val(testoSelezionato);
});

$("#listiniArray").change(function () {
  valore = $("#listiniArray").val();
  obiettivo = "#prodottiDelLisitno_" + valore;
  $(".prodottiArray").each(function(){
    $(this).val("");
  });
  $("#prodAppoId").val("");
  $("#prodAggiungiOff").removeClass("d-none");
  $("#prodAggiungi").addClass("d-none");
  if ($(obiettivo).hasClass("d-none")) {
    $(".prodottiDelLisitno").each(function(){
      $(this).addClass("d-none");
    });
    $(obiettivo).removeClass("d-none");
  } else {
    $(obiettivo).addClass("d-none");
  }
});


function attribuisciVal(elm,dest) {
  valore=$(elm).val();
  $(dest).val(valore);
}
function comunicaProdDaEliminare(ID,nome) {
  $("#eliminaProdTitID").text(nome+" ("+ID+")");
  $("#eliminaProdottoID").val(ID);
}
function comunicaRisorsaDaEliminare(ID,nome) {
  $("#eliminaRisorsaTitID").text(nome+" ("+ID+")");
  $("#eliminaRisorsaID").val(ID);
}

function prodPronto(elm,nomeProd,list, questo) {
  // valore = $(elm).val();
  // prima di agg prod, controllare se già presente in #prevElencoProd
  prodEsistentiString = $("#prevElencoProd").val();
  prodEsistentiArray = prodEsistentiString.split(",");
  prodEsistentiArrayTot = prodEsistentiArray.length;
  prodPre = "n";
  for (let i = 0; i < prodEsistentiArrayTot; i++) {
    if (prodEsistentiArray[i] == elm) {
      prodPre = "s";
    }
  }
  
  prodGia = $("#prodAppoId").val();
  listGia = $("#prevListino").val();
  prodGiaArray = prodGia.split(",");
  prodGiaArrayTot = prodGiaArray.length;
  for (let p = 0; p < prodGiaArrayTot; p++) {
    if (prodGiaArray[p] == elm) {
      prodPre = "s";
    }
  }
  //ora controllare se c'è o no
  if (prodPre == "n") {    
    //test se ci isano già prodotti
    if (prodGia && prodGia!="") {
      prodGia += "," + elm;
      listGia += "," + list;
    } else { 
      prodGia =elm;
      listGia =list;
    }
    $("#prodAppoId").val(prodGia);
    $("#prevListino").val(listGia);
    prdoPronto = $("#prodAppoId").val();
    if (prdoPronto && prdoPronto !="") {
      $("#prodAggiungi").removeClass("d-none");
      // $("#elencoProdottiScegli").addClass("d-none");
      prodsV = $("#prodScelto").html();
      prodsV += "<strong>- " + nomeProd + "</strong><br>";
      $("#prodScelto").html(prodsV);
      $("#prodScelto").removeClass("d-none");
      $("#prodReset").removeClass("d-none");
      // alert(questo);
      $(questo).parentsUntil("tbody").addClass("bg-ev-giallo");
      $(questo).siblings(".deSelezProd").removeClass("d-none");
      $(questo).siblings(".avvAggiungi").removeClass("d-none");
      $(questo).addClass("d-none");
      // $("#prodAggiungiOff").addClass("d-none");
    } else {
      $("#prodAggiungi").addClass("d-none");
      $("#elencoProdottiScegli").removeClass("d-none");
      $(questo).siblings(".avvAggiungi").addClass("d-none");
      // $("#prodAggiungiOff").removeClass("d-none");
    }
  } else {
    alert("Prodotto già presente in questo preventivo o già selezionato. Se vuoi, aumenta la relativa quantità");
  }
}
function disattSelez(elm,pr,nomeProd) {
  // alert($(elm).siblings(".selezProd").text());
  $(elm).siblings(".selezProd").removeClass("d-none");
  $(elm).siblings(".avvAggiungi").addClass("d-none");
  $(elm).addClass("d-none");
  $(elm).parentsUntil("tbody").removeClass("bg-ev-giallo");
  //cancellare prod dai campi: prodAppoId e prevListino
  prodotti = $("#prodAppoId").val();
  prodottiArray = prodotti.split(",");
  prodottiArrayTot = prodottiArray.length;
  listini = $("#prevListino").val();
  listiniArray = listini.split(",");
  for (let desel = 0; desel < prodottiArrayTot;desel++) {
    if (prodottiArray[desel] == pr) {
      prodottiArray.splice(desel,1);
      listiniArray.splice(desel, 1);
      prodotti = prodottiArray.toString();
      $("#prodAppoId").val(prodotti);
      listini = listiniArray.toString();
      $("#prevListino").val(listini);
      text = $("#prodScelto").html();
      document.getElementById("prodScelto").innerHTML = text.replace("<strong>- " + nomeProd + "</strong><br>", "");
      quantiProd = $("#prodAppoId").val();
      if (!quantiProd || quantiProd=="") {
        $("#prodAggiungi").addClass("d-none");
        $("#prodScelto").html("");
      }
      break;
    } 
  }
}

$("#prodReset").click(function () {
  $("#prodAggiungi").addClass("d-none");
  $("#elencoProdottiScegli").addClass("d-none");
  $("#prodScelto").text("");
  $("#prodScelto").addClass("d-none");
  $("#prodReset").addClass("d-none");
  $("#apriElencoProd").removeClass("d-none");
});

$("#prevEmitt").change(function () {
  verificaSalva();
});
$("#prevTitolo").keyup(function () {
  verificaSalva();
});
$("#prevData").change(function () {
  verificaSalva();
});
$("#prevAutoreScegli").change(function () {
  verificaSalva();
});

function verificaSalva() {
  emitt = $("#prevEmitt").val();
  titolo = $("#prevTitolo").val();
  data = $("#prevData").val();
  autore = $("#prevAutore").val();
  if (emitt && emitt != "" && titolo && titolo != "" && data && data != "" && autore && autore != "") {
    $("#prevSalva").prop("type", "submit");
    $("#prevSalva").removeClass("d-none");
    $("#prevSalvaOff").addClass("d-none");
  } else {
    $("#prevSalva").prop("type","button");
    $("#prevSalva").addClass("d-none");
    $("#prevSalvaOff").removeClass("d-none");
  }
}

function innescaSideMenu(istr) {
  if (istr == "largo") {
    $("#sideMenuWrap").css('z-index','9999');
    $("#sideMenuWrap").css('box-shadow','0px 5px 10px rgba(0,0,0,0.75)');
    $("#sideMenu").removeClass("stretto");
    $("#sideMenu").addClass("largo");
  } else {
    $("#sideMenuWrap").css('z-index','9');
    $("#sideMenuWrap").css('box-shadow','0px 5px 10px rgba(0,0,0,0.75) inset');
    $("#sideMenu").removeClass("largo");
    $("#sideMenu").addClass("stretto");
  }
}

function aggiornaQta(prodId) {
  prodotto = "#scontaProd_" + prodId;
  nuoveQta = "";
  $(".prodQta").each(function () {
    nuovaQta = $(this).val();
    // alert(nuovaQta);
    if (nuoveQta == "") {
      nuoveQta += nuovaQta;
    } else {
      nuoveQta += "," + nuovaQta;
    }
    // alert(nuoveQta);
  });
  $("#prevElencoQtaProd").val(nuoveQta);
  $(prodotto).find(".cancellaProd").addClass("d-none");
  $(prodotto).find(".avvisoSalva").removeClass("d-none");
}

function aggiornaIve(prodId) {
  prodotto = "#scontaProd_" + prodId;
  nuoveIve = "";
  $(".prodIva").each(function () {
    nuovaIva = $(this).val();
    // alert(nuovaQta);
    if (nuoveIve == "") {
      nuoveIve += nuovaIva;
    } else {
      nuoveIve += "," + nuovaIva;
    }
    // alert(nuoveQta);
  });
  $("#prevElencoIvaProd").val(nuoveIve);
  $(prodotto).find(".cancellaProd").addClass("d-none");
  $(prodotto).find(".avvisoSalva").removeClass("d-none");
}

function cancProd(elm,prodId) {
  //recupera lista prod e qta
  //trasf entrambe in array
  prodEsistentiString = $("#prevElencoProd").val();
  prodEsistentiArray = prodEsistentiString.split(",");
  prodEsistentiArrayTot = prodEsistentiArray.length;
  //lisitni
  prodRifListString = $("#prevListRifProd").val();
  prodRifListArray = prodRifListString.split(",");
  // alert(prodEsistentiArray[0]+" "+prodEsistentiArray[1]);
  prevElencoQtaProdString = $("#prevElencoQtaProd").val();
  prevElencoQtaProdArray = prevElencoQtaProdString.split(",");
  // ...iva...
  prevElencoIvaProdString = $("#prevElencoIvaProd").val();
  prevElencoIvaProdArray = prevElencoIvaProdString.split(",");
  // .. e anche gli sconti
  prevElencoScontoProdString = $("#prevElencoScontoProd").val();
  prevElencoScontoProdArray = prevElencoScontoProdString.split(",");
  // .. e la tipologia di sconti
  prevElencoTipoScontoProdString = $("#prevElencoTipoScontoProd").val();
  prevElencoTipoScontoProdArray = prevElencoTipoScontoProdString.split(",");
  //verifica con for quale indice contiene il prodId da eliminare nell'arry elenco prod
  // elimina quell'index dalle due array con .splice(i, 1)
  for (let p = 0; p < prodEsistentiArrayTot;p++) {
    // alert(prodEsistentiArrayTot+" "+prodEsistentiArray[p]+" "+prodId+" "+p);
    if (prodEsistentiArray[p] == prodId) {
      prodEsistentiArray.splice(p,1);
      prevElencoQtaProdArray.splice(p, 1);
      prevElencoIvaProdArray.splice(p, 1);
      prodRifListArray.splice(p, 1);
      prevElencoScontoProdArray.splice(p, 1);
      prevElencoTipoScontoProdArray.splice(p, 1);
      break;
    }
  }
  // trasf le 4 array in stringhe
  prodEsistentiString = prodEsistentiArray.toString();
  prodRifListString = prodRifListArray.toString();
  prevElencoIvaProdString = prevElencoIvaProdArray.toString();
  prevElencoQtaProdString = prevElencoQtaProdArray.toString();
  prevElencoScontoProdString = prevElencoScontoProdArray.toString();
  prevElencoTipoScontoProdString = prevElencoTipoScontoProdArray.toString();
  // alert(prodEsistentiString+" "+prevElencoQtaProdString);
  // //inserisci le 4 stringhe nei rispettivi input
  $("#prevElencoProd").val(prodEsistentiString);
  $("#prevListRifProd").val(prodRifListString);
  $("#prevElencoIvaProd").val(prevElencoIvaProdString);
  $("#prevElencoQtaProd").val(prevElencoQtaProdString);
  $("#prevElencoScontoProd").val(prevElencoScontoProdString);
  $("#prevElencoTipoScontoProd").val(prevElencoTipoScontoProdString);
  // // fai sparire il canc e attiva la dizione "PREMI SALVA"
  $(elm).addClass("d-none");
  $(elm).siblings(".avvisoSalva").removeClass("d-none");
}

function scontaProd(prodId) {
  // determino entità sconto
  prodotto = "#scontaProd_" + prodId;
  sconto = $(prodotto).find(".prodSconto").val();
  tipoSconto = $(prodotto).find(".prodTipoSconto").val();
  // alert(prodotto+" - "+sconto+" - "+tipoSconto);
  //recupera lista prod e trasf in array
  prodEsistentiString = $("#prevElencoProd").val();
  prodEsistentiArray = prodEsistentiString.split(",");
  prodEsistentiArrayTot = prodEsistentiArray.length;
  // anche gli sconti
  prevElencoScontoProdString = $("#prevElencoScontoProd").val();
  prevElencoScontoProdArray = prevElencoScontoProdString.split(",");
  // .. e la tipologia di sconti
  prevElencoTipoScontoProdString = $("#prevElencoTipoScontoProd").val();
  prevElencoTipoScontoProdArray = prevElencoTipoScontoProdString.split(",");
  //verifica con for quale indice contiene il prodId da scontare nell'arry elenco prod
  // aggiorna quell'index dalle due array con .splice(i, 1)
  for (let p = 0; p < prodEsistentiArrayTot;p++) {
    // alert(prodEsistentiArrayTot+" "+prodEsistentiArray[p]+" "+prodId+" "+p);
    if (prodEsistentiArray[p] == prodId) {
      prevElencoScontoProdArray.splice(p, 1,sconto);
      prevElencoTipoScontoProdArray.splice(p, 1,tipoSconto);
      break;
    }
  }
  // trasf le 2 array in stringhe
  prevElencoScontoProdString = prevElencoScontoProdArray.toString();
  prevElencoTipoScontoProdString = prevElencoTipoScontoProdArray.toString();
  // alert(prodEsistentiString+" "+prevElencoQtaProdString);
  // //inserisci le 2 stringhe nei rispettivi input
  $("#prevElencoScontoProd").val(prevElencoScontoProdString);
  $("#prevElencoTipoScontoProd").val(prevElencoTipoScontoProdString);
  // // fai sparire il canc e attiva la dizione "PREMI SALVA"
  // alert("attivare salva");
  $(prodotto).find(".cancellaProd").addClass("d-none");
  $(prodotto).find(".avvisoSalva").removeClass("d-none");
}

$("#tipoContratto").change(function () {
  valore = $("#tipoContratto").val();
  // alert(valore);
  if (valore == "rate") {
    $("#NewcontrattoDurata").val("");
    $("#NewcontrattoFrequenza").val("");
    $("#NewcontrattoDurata").removeProp("readonly");
    $("#NewcontrattoFrequenza").removeProp("readonly");
  } else {
    $("#NewcontrattoDurata").val("1");
    $("#NewcontrattoFrequenza").val("1");
    $("#NewcontrattoDurata").prop("readonly","true");
    $("#NewcontrattoFrequenza").prop("readonly","true");
  }
  testCreaContratto();
});

$("#NewcontrattoPartenza").change(function () {
  testCreaContratto();
});
$("#NewcontrattoFine").change(function () {
  testCreaContratto();
});
$("#NewcontrattoPrevRif").change(function () {
  testCreaContratto();
});
$("#NewcontrattoDataInizio").change(function () {
  testCreaContratto();
});
$("#NewcontrattoDurata").change(function () {
  testCreaContratto();
});
$("#NewcontrattoFrequenza").change(function () {
  testCreaContratto();
});
$("#NewcontrattoMeseUT").change(function () {
  testCreaContratto();
});
$("#NewcontrattoPrimaRataImportoEuro").change(function () {
  testCreaContratto();
});
$("#NewcontrattoPrimaRataImportoCent").change(function () {
  testCreaContratto();
});
$("#NewcontrattoRataPassword").on('input change keyup', function () {
  testCreaContratto();
});

$("#CambiaModPagamento").change(function () {
  nuovoIDMetodo = $("#CambiaModPagamento").val();
  $('#mod_pagamentoID').val(nuovoIDMetodo);
});

$("#cercaPresenti").change(function () {
  valore = $("#cercaPresenti").val();
  if (valore == "presenti") {
    $(".prodotto").each(function () {
      if (!$(this).hasClass("bg-ev-giallo")) {
        $(this).addClass("d-none");
      } else {
        $(this).removeClass("d-none");
      }
    });
  } else {
    if (valore =="") {
      $(".prodotto").each(function () {
        $(this).removeClass("d-none");
      });
    } else {
      $(".prodotto").each(function () {
        if (!$(this).hasClass("bg-ev-giallo")) {
          $(this).removeClass("d-none");
        } else {
          $(this).addClass("d-none");
        }
      });
    }
  }
});

function testCreaContratto() {
  // Campi obbligatori base
  val1a = $("#NewcontrattoPartenza").val();
  val1b = $("#NewcontrattoFine").val();
  val1 = $("#NewcontrattoPrevRif").val();
  val2 = $("#NewcontrattoDataInizio").val();
  valTipo = $("#tipoContratto").val();
  val5 = $("#NewcontrattoRataPassword").val();
  
  // Valida NewcontrattoRataPassword: max 8 caratteri alfanumerici
  var passwordValid = false;
  if (val5 && val5 != "") {
    var alphanumericRegex = /^[a-zA-Z0-9]+$/;
    if (val5.length <= 8 && alphanumericRegex.test(val5)) {
      passwordValid = true;
    }
  }
  
  // Controlla campi base obbligatori
  var baseFieldsValid = val1a && val1a != "" && 
                        val1b && val1b != "" && 
                        val1 && val1 != "" &&
                        val2 && val2 != "" && 
                        valTipo && valTipo != "" && 
                        passwordValid;
  
  // Se tipoContratto = "rate", controlla anche Durata e Frequenza
  var rateFieldsValid = true;
  if (valTipo == "rate") {
    val3 = $("#NewcontrattoDurata").val();
    val4 = $("#NewcontrattoFrequenza").val();
    rateFieldsValid = val3 && val3 != "" && val4 && val4 != "";
  }
  
  // Mostra registraOn solo se tutti i campi richiesti sono validi
  if (baseFieldsValid && rateFieldsValid) {
    $("#registraOn").removeClass("d-none");
    $("#registraOff").addClass("d-none");
  } else {
    $("#registraOn").addClass("d-none");
    $("#registraOff").removeClass("d-none");
  }
}

$("#fatturaImportoCustomEuro").keyup(function () {
  $("#fatturaNotaImportoCustom").css('border','2px solid #f00');
});

$("input[name='cercaLead']").keyup(function () {
  cercaNc = $("input[name='cercaLead']").val();
  cerca = cercaNc.toLowerCase();
  $("#btnLeadCont").find(".btnLead").each(function(){
    valore = $(this).text();
    valoreLc = valore.toLowerCase();
    // alert(valoreLc);
    result = valoreLc.match(cerca);
    if (result != null) {
      $(this).css("display", "inline-block");
    } else {
      $(this).css("display", "none");
    }
  });
});

$("input[name='cercaKliente']").keyup(function () {
  cercaNc = $("input[name='cercaKliente']").val();
  cerca = cercaNc.toLowerCase();
  $("#btnKliCont").find(".btnLead").each(function(){
    valore = $(this).text();
    valoreLc = valore.toLowerCase();
    result = valoreLc.match(cerca);
    if (result != null) {
      $(this).css("display","inline-block");
    } else {
      $(this).css("display", "none");
    }
  });
});

$("input[name='cercaPrev']").keyup(function () {
  cercaNc = $("input[name='cercaPrev']").val();
  cerca = cercaNc.toLowerCase();
  $("#contrContenitore").find(".btnContr").each(function(){
    valore = $(this).text();
    valoreLc = valore.toLowerCase();
    result = valoreLc.match(cerca);
    if (result != null) {
      $(this).css("display","inline-block");
    } else {
      $(this).css("display", "none");
    }
  });
});

//aggiungi lisitno a prodotto
function questoList(stesso,elm) {
  $(".listinoDaColl").each(function () {
    // alert("giallo");
    $(this).removeClass("bg-ev-giallo");
  });
  $(stesso).parent().addClass("bg-ev-giallo");
  $("#nuovoListAss").val(elm);
}

function rispondiMsg(elm, stesso) {
  $("#msgTitolo").val("");
  $(".messaggio").each(function(){
    $(this).removeClass("bg-ev-giallo");
  });
  numero = $("#msgRispondi").val();//prende il messaggio a cui rispondere
  // elemento = "#msg_" + elm;//
  
  if (numero==elm) {
    $("#msgTitolo").removeClass("d-none");
    $("#msgRispondi").val("");//campo con numero del msg a cui rispondere
    $("#inviaMsg").css('display','flex');//bottone invia
    $("#rispMsg").css('display','none');// bottone rispondi
    $(stesso).parent(".messaggio").removeClass("bg-ev-giallo");//messaggio selezionato
  } else {
    $("#msgTitolo").addClass("d-none");
    $(stesso).parent(".messaggio").addClass("bg-ev-giallo");
    $("#msgRispondi").val(elm);
    $("#inviaMsg").css('display','none');
    $("#rispMsg").css('display','flex');
  }
}

function eliminaMsg(elm,stesso) {
  $(stesso).toggle();
  chi = "#eliminaSicuro_" + elm;
  $(chi).toggle();
}

function eliminaMsgAnnulla(elm) {
  spann = "#eliminaSicuro_" + elm;
  $(spann).toggle();
  chi = "#btnEliminaMsg_" + elm;
  $(chi).toggle();
}

function eliminaMsgDef(elm) {
  chi = "#msg_" + elm;
  $(chi).remove();
  $("#msgNuovo").val("");
  $("#msgRispondi").val("");
  var contenuto = $("#msgContainer").html();
  var risorsa = $("#IDrisorsa").val();
  
  // Get the nonce from the form
  const nonce = $('input[name="_wpnonce"]').val();
  
  $.ajax({
    type:'POST',
    url: themeBaseUrl + '/aggiorna-chat.php',
    data: {
      contenutoP: contenuto,
      risorsaP: risorsa,
      _wpnonce: nonce
    },
    success:function(result){
      console.log('Chat aggiornata:', result);
    },
    error: function(xhr, status, error) {	
      console.error('Errore aggiornamento chat:', xhr.responseText);
      let errorMessage = 'Errore durante l\'aggiornamento della chat. Prova a ricaricare la pagina.';
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        console.log('Response is not valid JSON:', xhr.responseText);
      }
      alert("Errore dal server: " + errorMessage);
    }
  })
}


function msgInvia(modo) {
  ilMsg = $("#msgNuovo").val();
  ilTitolo = $("#msgTitolo").val();
  if (ilMsg && ilMsg!="") {

    let msgTot = document.getElementsByClassName("messaggio").length;
    nMsg = msgTot + 1;
    contenuto = $("#msgNuovo").val();
    IDautore = $("input[name='IDautore']").val();
    nomeAutore = $("input[name='nomeAutore']").val();
    msgRispondiCit = "";
    bgColMessaggio = "bg-white";
    msgRispondi = $("#msgRispondi").val();
    
    const today = new Date();
    quando =today.toDateString();
    quandoIt =today.toLocaleDateString();
    margineBasso = "py-2 mb-0";
    brdBasso = "border-bottom border-top";
    rientro = "";
    if (msgRispondi !="") {
      msgRispondiCit = '<a href="#msg_'+msgRispondi+'" class="font-12">Risposta al messaggio '+msgRispondi+'</a><br>';
      bgColMessaggio = "bg-light";
      margineBasso = "mb-0";
      rientro = "border-left:2px solid #ccc;margin-left:4px;";
      brdBasso = "";
    }
    if (ilTitolo && ilTitolo!="") {
      titoloMsg = ilTitolo+"<br>";
    } else {
      titoloMsg = "";
    }
    rispondi = "<button type='button' onclick='rispondiMsg("+nMsg+",this)' class='btn-alink ms-2' style='transform: scaleX(-1)'><i class='ph-fill ph-share-fat font-20 testo-arancione'></i></button>";
    elimina = "<button id='btnEliminaMsg_"+nMsg+"' type='button' onclick='eliminaMsg(" + nMsg + ",this)' class='btn-alink ms-2'><i class='ph-fill ph-trash font-20 testo-rosso'></i></button>";
    eliminaSicuro = "<span id='eliminaSicuro_"+nMsg+"' class='font-14 border py-2 rounded px-3 ms-2' style='display:none'>Elimino messaggio? <button type='button' class='btn-alink ms-2 testo-rosso' onclick='eliminaMsgDef(" + nMsg + ")'>SÌ</button> - <button type='button' class='btn-alink ms-2' onclick='eliminaMsgAnnulla(" + nMsg + ")'>NO</button></span>";
    condividiMsgBtn = "<button type='button' onclick='condividiMsg(" + nMsg + ")' data-bs-toggle='modal' data-bs-target='#condividiMsg' class='btn-alink ms-2 testo-brand'><i class='ph-fill ph-share-network'></i></button>";
    messaggio = '<p id="msg_'+nMsg+'" class="messaggio '+brdBasso+' p-2 '+bgColMessaggio+' '+margineBasso+'" style="'+rientro+'">'+msgRispondiCit+'<span class="badge text-bg-secondary me-2">'+nMsg+'</span> <span class="titoloMsg font-600">'+titoloMsg+'</span> <span class="idAutore d-none">' + IDautore + '</span> <span class="nomeAutore  font-12">' + nomeAutore + '</span> <span class="dataMsg d-none">' + quando + '</span><span class="dataMsgITA font-12">'+quandoIt+'</span>'+rispondi+elimina+eliminaSicuro+condividiMsgBtn+'<br><span class="msgAutore text-black">' + contenuto + '</span></p>';
    
    if (!msgTot) {
      $("#msgContainer").text("");  
    }
    if (modo == "rispondi") { 
      elmPadre = "#msg_" + msgRispondi;
      $("#msgContainer").find(elmPadre).after(messaggio);
    } else {
      $("#msgContainer").append(messaggio);
    }
    $("#msgNuovo").val("");
    $("#msgTitolo").val("");
    $("#msgTitolo").removeClass("d-none");
    $("#msgRispondi").val("");
    $("#chatTitolo").val("");
    $(".messaggio").each(function () {
      $(this).css("display", "block");
      $(this).removeClass("bg-ev-giallo");
    });
    var contenuto = $("#msgContainer").html();
    var risorsa = $("#IDrisorsa").val();
    // alert(contenuto);
    // Get the nonce from the form
    const nonce = $('input[name="_wpnonce"]').val();
    
  $.ajax({
    type:'POST',
    url: themeBaseUrl + '/aggiorna-chat.php',
      data: {
        contenutoP: contenuto,
        contenutoTestoP: ilMsg,
        risorsaP: risorsa,
        _wpnonce: nonce
      },
      success:function(result){
        console.log('Chat aggiornata:', result);
        if (modo != "rispondi") {
          $("#msgContainer").scrollTop(9999999999);
        }
      },
      error: function(xhr, status, error) {	
        console.error('Errore aggiornamento chat:', xhr.responseText);
        let errorMessage = 'Errore durante l\'aggiornamento della chat. Prova a ricaricare la pagina.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.log('Response is not valid JSON:', xhr.responseText);
        }
        alert("Errore dal server: " + errorMessage);
      }
    })
    if (modo=="rispondi") {
      $(".messaggio").each(function () {
        $(this).removeClass("bg-ev-giallo");
      });
      $("#inviaMsg").css('display','flex');
      $("#rispMsg").css('display','none');
  }
  }
}

function filtraAutoriChat() {
  autoreScelto = $("#elencoAutoriChat").val();
  if (autoreScelto=="" || !autoreScelto) {
    $(".messaggio").each(function () {
      $(this).css("display", "block");
    });
  } else {
    $(".messaggio").each(function () {
      autoreMessaggio = $(this).find(".nomeAutore").text();
      if (autoreScelto != autoreMessaggio) {
        $(this).css("display", "none");
      } else {
        $(this).css("display", "block");
      }
    });
  }
}

$("#chatTitolo").keyup(function () {
  titoloE = $("#chatTitolo").val();
  titolo = titoloE.toLowerCase();
  $(".messaggio").each(function () {
    valoreE = $(this).find(".titoloMsg").text();
    valore = valoreE.toLowerCase();
    // alert(valore);
    let position = valore.search(titolo);
    if (position >= 0) {
      $(this).css("display","block");
    } else {
      $(this).css("display", "none");
    }
  });
});


function filtraChatData() {
  const minute = 1000 * 60;
  const hour = minute * 60;
  const day = hour * 24;
  const year = day * 365;
  let dataDal = $("#chatDataDal").val();
  let dataDalPm = Date.parse(dataDal);
  let dataDalP = Math.round(dataDalPm / day);
  let dataAl = $("#chatDataAl").val();
  let dataAlPm = Date.parse(dataAl);
  let dataAlP = Math.round(dataAlPm / day);
    $(".messaggio").each(function () {
      let dataMessaggio = $(this).find(".dataMsg").text();
      let dataMessaggioPm = Date.parse(dataMessaggio);
      let dataMessaggioP = Math.round(dataMessaggioPm / day);
      // alert("msg: "+dataMessaggio+"("+dataMessaggioP+") - da: "+dataDal+"("+dataDalP+") - a: "+dataAl+"("+dataAlP+")");
      if (dataAlP) {
        if (dataMessaggioP >= dataDalP && dataAlP >= dataMessaggioP) {
          // alert("la data è nel range");
            $(this).css("display","block");
          } else {
            // alert("la data NON è nel range");
            $(this).css("display", "none");
          }
        } else {
          if (dataDalP) {
            if (dataMessaggioP == dataDalP) {
              // alert("la data è nel range");
              $(this).css("display","block");
            } else {
              // alert("la data NON è nel range");
              $(this).css("display", "none");
            }
          } else {
            alert("Inserisci almeno la prima data");
          }
          // alert("dal: "+dataDalP+" prev:"+dataMessaggioP+" al: "+dataAlP);
        }
        
      });
    }
    
function pulisciFiltriChat() {
  dataDal = $("#chatDataDal").val("");
  dataAl = $("#chatDataAl").val("");
  autoreScelto = $("#elencoAutoriChat").val("");
  $(".messaggio").each(function () {
    $(this).css("display","block");
  });
}


function condividiMsg(elm) {
  msgDaCond = "#msg_" + elm;
  autoreMsg = $(msgDaCond).find(".nomeAutore").text();
  dataMsg = $(msgDaCond).find(".dataMsgITA").text();
  msgAutore = $(msgDaCond).find(".msgAutore").text();
  msgRisorsa = $("input[name='risorsaMsgDaCondividere']").val();
  msgCompleto = "L\'utente " + autoreMsg + " in data " + dataMsg + " ha scritto il seguente messaggio su " + msgRisorsa + ": " + msgAutore;
  $("input[name='testoMsgDaCondividere']").val(msgCompleto);
  // alert(msgCompleto);
}

function attivaCondivisione() {
  // destinatarioEmailMsgCondividi = $("#destinatarioEmailMsgCondividi").val();
  // alert(destinatarioEmailMsgCondividi);
  // if (destinatarioEmailMsgCondividi && destinatarioEmailMsgCondividi=="") {
    $('#alertBtnCondMsg').addClass('d-none');
    $('#btnCondMsg').removeClass('d-none');
  // }
}


function filtraChatSM() {
  val = $("#filtroChatSM").val();
  if (val && val != "") {
    $(".messaggio").each(function () {
      chi = $(this).find(".nomeAutore").text();
      // alert(chi);
      if (chi != val) {
        $(this).addClass("d-none");
      }
    });
  } else {
    $(".messaggio").each(function () {
      $(this).removeClass("d-none");
    });
  }
}

function attivaMsgChat() {
  $(".messaggio").each(function () {
    $(this).removeClass("d-none");
  });
}

//INIZIO CHAT
function caricaContanutoChat(chatID,amm,divScr,creatore,qualeBottone,autore,nomeAutore) {
  const nonce = $('#carica-contenuto-chat-nonce').val();
  
  // Debug: verifica che il nonce esista
  if (!nonce) {
    console.error('ERRORE: Nonce non trovato! Elemento #carica-contenuto-chat-nonce non presente o vuoto.');
    alert('Errore: Token di sicurezza non trovato. Ricarica la pagina.');
    return;
  }
  
  console.log('Debug caricaContanutoChat - Chat ID:', chatID);
  console.log('Debug caricaContanutoChat - Nonce:', nonce);
  
  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/carica-contenuto-chat.php",
    dataType: "json",
    data: {
      chatIDP: chatID,
      _wpnonce: nonce,
    },
    success: function (result) {
      if (result && result.success) {
        const data = result.data || {};
        if (data.stylesheet && !$('link[data-chat-styles="true"]').length) {
          const stylesheetLink = document.createElement('link');
          stylesheetLink.rel = 'stylesheet';
          stylesheetLink.href = data.stylesheet;
          stylesheetLink.type = 'text/css';
          stylesheetLink.media = 'all';
          stylesheetLink.setAttribute('data-chat-styles', 'true');
          document.head.appendChild(stylesheetLink);
        }
        console.log("Contenuto chat caricato:", data);
        console.log("Titolo chat:", data.titolo_chat);
        // Inserisci il titolo solo se chatTipo è "g" o "s"
        if (data.chatTipo === "g" || data.chatTipo === "s") {
          const titoloCompleto = data.titolo_chat || "";
          let titoloConIcona = "";
          
          // Aggiungi l'icona appropriata in base al tipo di chat
          if (data.chatTipo === "g") {
            titoloConIcona = '<i class="ph-fill ph-users-four me-2"></i>' + titoloCompleto;
          } else if (data.chatTipo === "s") {
            titoloConIcona = '<i class="ph-fill ph-user me-2"></i>' + titoloCompleto;
          }
          
          $("#titoloChat").html(titoloConIcona);
          
          // Se è chat tipo "g", inserisci l'elenco dei partecipanti in #nomiPartecipantiChat
          if (data.chatTipo === "g" && data.nomiPartecipanti && data.nomiPartecipanti.length > 0) {
            const nomiPartecipanti = data.nomiPartecipanti.join(", ");
            $("#nomiPartecipantiChat").text(nomiPartecipanti);
          } else {
            $("#nomiPartecipantiChat").text("");
          }
        } else {
          $("#titoloChat").text("");
          $("#nomiPartecipantiChat").html("");
        }
        // per la modifica della chat di gruppo
        $("#modificaChatGruppoId").val(chatID);
        $("#modificaChatGruppoTitolo").val(data.titolo_chat || "");
        $("#modificaChatGruppoPartecipanti").val(data.chatPartecipanti || "");
        $("#modificaChatGruppoAmministratori").val(data.chatAmministratori || "");
        $("#modificaChatGruppoDivietoScrittura").val(data.chatDivietoScrittura || "");
        $("#modificaChatGruppoNotifichePartecipanti").val(data.chatNotifichePartecipanti || "");
        $("#numChatMessaggio").val(chatID);
        $("#modificaChatcreatore").val(data.chatCreatore || "");
        $("#chat-tipo").val(data.chatTipo || "");
        $("#chat-divieto-scrittura").val(divScr || "");
        if (data.chatTipo == "s") {
          $("#btnModificaChat").addClass("d-none");
        } else {
          $("#btnModificaChat").removeClass("d-none");
          if (amm == "n") {
            $("#btnModificaChat").addClass("d-none");
          }
          if (creatore == "s") {
            $("#btnModificaChat").removeClass("d-none");
          }
        }
        aggiungiItemAElencoModificaChatGruppo(
          "modificaChatGruppoPartecipantiSel",
          "elencoModificaChatGruppoPartecipanti",
          "modificaChatGruppoPartecipanti"
        );
       
        $("#contenutoChat").html(data.contenuto_html || "");
        if (divScr == "s") {
          $("#formNuovoMessaggio").addClass("d-none");
        } else {
          $("#formNuovoMessaggio").removeClass("d-none");
          $("#btnInviaMessaggio").attr(
            "onclick",
            "inviaMessaggio(" + chatID + "," + autore + ",\"" + nomeAutore + "\",\"" + data.chatTipo + "\")"
          );
        }
        $(".bottoneChat").each(function () {
          $(this).removeClass("chatScelta");
          $(this).addClass("btn-chat");
        });
        $(qualeBottone).addClass("chatScelta");
        $(qualeBottone).removeClass("btn-chat");
      } else {
        const errorMessage = (result && result.data && result.data.message) ? result.data.message : 'Risposta non valida dal server.';
        console.error("Errore caricamento contenuto chat:", errorMessage);
        alert("Errore dal server: " + errorMessage);
      }
      verificaProprietaMessaggi(autore);
    },
    error: function (xhr, status, error) {
      console.error("Errore caricamento contenuto chat");
      console.error("Status:", status);
      console.error("Error:", error);
      console.error("Status Code:", xhr.status);
      console.error("Response Text:", xhr.responseText);
      console.error("Response JSON:", xhr.responseJSON);
      
      let errorMessage =
        "Errore durante il caricamento del contenuto della chat. Prova a ricaricare la pagina.";
      if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
        errorMessage = xhr.responseJSON.data.message;
      } else {
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.error("Response is not valid JSON:", xhr.responseText);
        }
      }
      
      // Messaggio più dettagliato per errore 403
      if (xhr.status === 403) {
        errorMessage = "Errore 403: " + errorMessage + "\n\nIl token di sicurezza potrebbe essere scaduto.\nRicarica la pagina per ottenerne uno nuovo.";
      }
      
      alert("Errore dal server: " + errorMessage);
    },
  });
   const offcanvasResponsive = bootstrap.Offcanvas.getInstance(
     document.getElementById("offcanvasResponsive")
   );
   if (offcanvasResponsive) {
     offcanvasResponsive.hide();
   }
}

function aggiungiItemAElencoModificaChatGruppo(selezione, elenco, partecipanti) {
  const $select = $("#" + selezione);
  const $container = $("#" + elenco);
  $($container).html("");
  let text = $("#" + partecipanti).val();
  let listaPartecipanti = text.split(",").filter((item) => item !== "");

  const amministratori = String($("#modificaChatGruppoAmministratori").val() || "")
    .split(",")
    .map((item) => item.trim())
    .filter((item) => item !== "");

  const divietoScrittura = String($("#modificaChatGruppoDivietoScrittura").val() || "")
    .split(",")
    .map((item) => item.trim())
    .filter((item) => item !== "");

  listaPartecipanti.forEach((partecipanteID) => {
    const $optionSelezionata = $select
      .find("option")
      .filter(function () {
        return $(this).val() === String(partecipanteID);
      })
      .first();

    const testoSelezionato = $optionSelezionata.length
      ? $optionSelezionata.text().trim()
      : "";

    if (!testoSelezionato) {
      return;
    }

    const label = testoSelezionato;
    const isAdmin = amministratori.includes(partecipanteID);
    const haDivieto = divietoScrittura.includes(partecipanteID);
    
    
    const bottone =
    `<div class='partecipante d-flex justify-content-between align-items-center bg-light border-bottom p-2'><button title='Diventa Amministratore' type='button' id='btnNoAmministratore${partecipanteID}' onclick='commutaAmministratore(${partecipanteID},"modificaChatGruppoAmministratori")' class='bottoncino-arancione me-3'><i class='ph ph-crown-simple'></i></button>` +
    `<button title='Non amministratore' type='button' id='btnSiAmministratore${partecipanteID}' onclick='commutaAmministratore(${partecipanteID},"modificaChatGruppoAmministratori")' class='bottoncino-grigio me-3'><i class='ph ph-crown-simple'></i></button>` +
    label +
    `<button id='btnDivietoScrittura${partecipanteID}' type='button' title='Può scrivere' onclick='commutaDivietoScrittura(${partecipanteID},"modificaChatGruppoDivietoScrittura")' class='bottoncino-verde ms-auto${
      haDivieto ? " d-none" : ""
    }'><i class='ph ph-pencil'></i></button>` +
    `<button id='btnPermessoScrittura${partecipanteID}' type='button' title='Non può scrivere' onclick='commutaDivietoScrittura(${partecipanteID},"modificaChatGruppoDivietoScrittura")' class='bottoncino-grigio ms-auto${
      haDivieto ? "" : " d-none"
    }'><i class='ph ph-pencil-slash'></i></button>` +
    `<button type='button' class='bottoncino-rosso ms-3' onclick='eliminaItemAElenco("${partecipanteID}","modificaChatGruppoPartecipanti",this,"modificaChatGruppoDivietoScrittura","modificaChatGruppoAmministratori")'><i class='ph ph-x'></i></button></div>`;
    
    $container.append(bottone);

    if (isAdmin) {
      // alert("isAdmin: " + partecipanteID);
      $("#btnNoAmministratore" + partecipanteID).removeClass("d-none");
      $("#btnSiAmministratore" + partecipanteID).addClass("d-none");
    } else {
      // alert("not isAdmin: " + partecipanteID);
      $("#btnSiAmministratore" + partecipanteID).removeClass("d-none");
      $("#btnNoAmministratore" + partecipanteID).addClass("d-none");
    }
  });

  $("#modificaChatGruppoPartecipanti").val(listaPartecipanti.join(","));
}

function inviaMessaggio(chatID,autore,nomeAutore,chatTipo) {
  msg = $("#nuovoMessaggio").val();
  if (msg && msg != "") {
    const nonce = $('#invia-messaggio-nonce').val();
    const msgFormattato = formattaTesto(msg);
    // Conta quanti elementi .messaggio esistono già
    const numeroMessaggiEsistenti = $("#contenutoChat > .messaggio").length;
    const nuovoIdMessaggio = "msg" + (numeroMessaggiEsistenti + 1);
    if (chatTipo == "s") {
      nuovoMessaggio =
        '<div id="' + nuovoIdMessaggio + '" class="messaggio pt-2 position-relative"><button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button><p class="autore d-none mb-0">' +
        autore +
        '</p><p class="nomeAutoreMsg mb-0 font-10 d-none"><em>' +
        nomeAutore +
        "</em></p><p class='msgContenuto'>" +
        msgFormattato +
        "</p></div>";
    } else {
      nuovoMessaggio =
        '<div id="' + nuovoIdMessaggio + '" class="messaggio position-relative"><button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button><p class="autore d-none mb-0">' +
        autore +
        "</p><p class='nomeAutoreMsg mb-0 font-10'><em>" +
        nomeAutore +
        "<br></em></p><p class='msgContenuto'>" +
        msgFormattato +
        "</p></div>";
    }
    if ($("#contenutoChat").text() == "Non ci sono ancora messaggi") {
      $("#contenutoChat").html(nuovoMessaggio);
    } else {
      $("#contenutoChat").append(nuovoMessaggio);
    }
    // Rimuovi la classe .tuo da tutti gli elementi .messaggio prima di salvare il contenuto
    $("#contenutoChat > .messaggio").each(function() {
      $(this).removeClass("tuo");
    });
    nuovoContenutoChat = $("#contenutoChat").html();
    // alert("Contenuto chat: "+nuovoContenutoChat);
    $.ajax({
      type: "POST",
      url: themeBaseUrl + "/aggiorna-contenuto-chat.php",
      data: {
        chatIDP: chatID,
        contenutoP: nuovoContenutoChat,
        idAutoreP: autore,
        _wpnonce: nonce,
      },
      success: function (result) {
        console.log("Contenuto chat aggiornato:", result);
        $("#nuovoMessaggio").val("");
        verificaProprietaMessaggi(autore);
      },
      error: function (xhr, status, error) {
        console.error("Errore aggiornamento contenuto chat:", xhr.responseText);
        let errorMessage = "Errore durante l'aggiornamento del contenuto della chat. Prova a ricaricare la pagina.";
        if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
          errorMessage = xhr.responseJSON.data.message;
        } else {
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.data && response.data.message) {
              errorMessage = response.data.message;
            }
          } catch (e) {
            console.log("Response is not valid JSON:", xhr.responseText);
          }
          alert("Errore dal server: " + errorMessage);
        }
      }
    });
  }
}

function eliminaMessaggio(chatID, messaggioId, autore) {
  // Nascondi tutti i bottoni in #bottoniMessaggioSettings
  $('#bottoniMessaggioSettings > button').addClass('d-none');
  
  // Recupera il nonce
  const nonce = $('#elimina-messaggio-nonce').val();
  
  // Trova il messaggio usando l'id
  const $messaggio = $('#' + messaggioId);
  if ($messaggio.length === 0) {
    alert('Messaggio non trovato');
    return;
  }
  
  // Trova tutti i messaggi per calcolare l'indice (1-based) per il backend
  const $tuttiMessaggi = $('#contenutoChat > .messaggio');
  const numeroMessaggio = $tuttiMessaggi.index($messaggio) + 1;
  
  // Chiamata AJAX per eliminare il messaggio
  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/elimina-messaggio.php",
    dataType: "json",
    data: {
      chatIDP: chatID,
      numeroMessaggioP: numeroMessaggio,
      _wpnonce: nonce,
    },
    success: function (result) {
      if (result && result.success) {
        console.log("Messaggio eliminato:", result);
        
        // Chiudi la modale messaggioSettings solo dopo il successo
        const modalElement = document.getElementById('messaggioSettings');
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
          modal.hide();
        }
        
        // Ricarica il contenuto della chat
        const nonceCarica = $('#carica-contenuto-chat-nonce').val();
        $.ajax({
          type: "POST",
          url: themeBaseUrl + "/carica-contenuto-chat.php",
          dataType: "json",
          data: {
            chatIDP: chatID,
            _wpnonce: nonceCarica,
          },
          success: function (resultCarica) {
            if (resultCarica && resultCarica.success) {
              const data = resultCarica.data || {};
              $("#contenutoChat").html(data.contenuto_html || "");
              verificaProprietaMessaggi(autore);
            }
          },
          error: function (xhr, status, error) {
            console.error("Errore ricaricamento contenuto chat:", xhr.responseText);
          }
        });
      } else {
        const errorMessage = (result && result.data && result.data.message) ? result.data.message : 'Errore durante l\'eliminazione del messaggio.';
        console.error("Errore eliminazione messaggio:", errorMessage);
        alert("Errore: " + errorMessage);
        // La modale rimane aperta in caso di errore
      }
    },
    error: function (xhr, status, error) {
      console.error("Errore eliminazione messaggio:", xhr.responseText);
      let errorMessage = "Errore durante l'eliminazione del messaggio. Prova a ricaricare la pagina.";
      if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
        errorMessage = xhr.responseJSON.data.message;
      } else {
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.log("Response is not valid JSON:", xhr.responseText);
        }
      }
      alert("Errore: " + errorMessage);
      // La modale rimane aperta in caso di errore
    },
  });
}

function modificaMessaggioChat(chatID, messaggioId, autore) {
  // Recupera il contenuto dalla textarea
  const msgMarkdown = $('#modificaMessaggio').val();
  
  if (!msgMarkdown || msgMarkdown.trim() === '') {
    alert('Il messaggio non può essere vuoto');
    return;
  }

  // Converti il markdown in HTML usando formattaTesto
  const msgFormattato = formattaTesto(msgMarkdown);

  // Trova il messaggio usando l'id
  const $messaggioDaModificare = $('#' + messaggioId);
  if ($messaggioDaModificare.length === 0) {
    alert('Messaggio non trovato');
    return;
  }
  
  const $msgContenuto = $messaggioDaModificare.find('.msgContenuto');

  if ($msgContenuto.length === 0) {
    alert('Elemento .msgContenuto non trovato nel messaggio');
    return;
  }

  // Aggiorna il contenuto dello span .msgContenuto
  $msgContenuto.html(msgFormattato);

  // Rimuovi la classe .tuo da tutti gli elementi .messaggio prima di salvare il contenuto
  $("#contenutoChat > .messaggio").each(function() {
    $(this).removeClass("tuo");
  });

  // Recupera il contenuto aggiornato della chat
  const nuovoContenutoChat = $("#contenutoChat").html();

  // Recupera il nonce
  const nonce = $('#invia-messaggio-nonce').val();

  // Aggiorna il contenuto della chat nel database
  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/aggiorna-contenuto-chat.php",
    data: {
      chatIDP: chatID,
      contenutoP: nuovoContenutoChat,
      idAutoreP: autore,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Messaggio modificato:", result);
      // Chiudi la modale
      const modalElement = document.getElementById('messaggioSettings');
      const modal = bootstrap.Modal.getInstance(modalElement);
      if (modal) {
        modal.hide();
      }
      // Svuota la textarea
      $('#modificaMessaggio').val('');
      // Riapplica le classi .tuo
      verificaProprietaMessaggi(autore);
    },
    error: function (xhr, status, error) {
      console.error("Errore modifica messaggio:", xhr.responseText);
      let errorMessage = "Errore durante la modifica del messaggio. Prova a ricaricare la pagina.";
      if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
        errorMessage = xhr.responseJSON.data.message;
      } else {
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.log("Response is not valid JSON:", xhr.responseText);
        }
      }
      alert("Errore: " + errorMessage);
    },
  });
}

function rispondiMessaggio(messaggioId) {
  // Trova il messaggio usando l'id
  const $messaggioDaRispondere = $('#' + messaggioId);
  if ($messaggioDaRispondere.length === 0) {
    alert("Messaggio non trovato");
    return;
  }
  
  const $msgContenuto = $messaggioDaRispondere.find(".msgContenuto");

  if ($msgContenuto.length === 0) {
    alert("Elemento .msgContenuto non trovato nel messaggio");
    return;
  }

  // Recupera l'HTML dello span .msgContenuto e convertilo in markdown
  const htmlContenuto = $msgContenuto.html();
  const markdownContenuto = daHtmlaMarkdown(htmlContenuto);

  // Inserisci il contenuto nella textarea e rimuovi la classe d-none
  $("#testoMessaggioRispondi").text(markdownContenuto);
  $("#modificaMessaggio").val("");
  $("#modificaMessaggio").removeClass("d-none");
  $("#btnEliminaMessaggio").addClass("d-none");
  $("#btnModificaMessaggio").addClass("d-none");
  $("#bannerMessaggioRispondi").removeClass("d-none");
  // Gestisci la visibilità dei bottoni
  $("#btnRispondiMessaggio").addClass("d-none");
  $("#btnRegistraRispondiMessaggio").removeClass("d-none");
}

function inoltraMessaggio() {
  // Recupera l'id del messaggio dall'input
  const messaggioId = $('#numMessaggio').val();
  if (!messaggioId) {
    alert('Errore: ID messaggio non trovato');
    return;
  }
  ilMessaggio = "#" + messaggioId;
  // Crea un elemento temporaneo per rimuovere solo il primo button
  const $tempDiv = $('<div>').html($(ilMessaggio).html());
  $tempDiv.find('button').first().remove();
  $tempDiv.find('a.risposta').remove();
  $tempDiv.find('p.autoreInoltro').remove();
  $tempDiv.find('p.nomeAutoreInoltroMsg').remove();

  
  ilContenutoDelMessaggio =$tempDiv.html();
  
  $("#chatCopiaInoltraMessaggio").html(ilContenutoDelMessaggio);
  
  // alert($("#chatCopiaInoltraMessaggio").html());
  // Rimuovi la classe d-none se presente per rendere visibile l'elemento
  $('#listaChatInoltro').removeClass('d-none');
  
  // Nascondi tutti i bottoni contenuti in #bottoniMessaggioSettings
  $('#bottoniMessaggioSettings > button').addClass('d-none');
  
  // Verifica che il contenuto sia stato inserito prima di chiamare mostraListaChatInoltro
  
  mostraListaChatInoltro();
}

function mostraListaChatInoltro() {
  console.log('mostraListaChatInoltro() - INIZIO');
  
  // Rimuovi il contenuto precedente (paragrafo, lista, bottone) ma preserva il div#chatCopiaInoltraMessaggio
  const $listaChatInoltro = $('#listaChatInoltro');
  console.log('$listaChatInoltro trovato:', $listaChatInoltro.length);
  
  const $divMessaggio = $listaChatInoltro.find('#chatCopiaInoltraMessaggio');
  console.log('$divMessaggio trovato:', $divMessaggio.length);
  
  // Salva il contenuto di #chatCopiaInoltraMessaggio se esiste e non è vuoto
  const contenutoMessaggio = $divMessaggio.length > 0 && $divMessaggio.html().trim() !== '' 
    ? $divMessaggio.html() 
    : null;
  console.log('Contenuto salvato in mostraListaChatInoltro:', contenutoMessaggio);
  console.log('$divMessaggio.html() prima:', $divMessaggio.length > 0 ? $divMessaggio.html() : 'non trovato');
  
  // Rimuovi solo gli elementi aggiunti dinamicamente (non il div#chatCopiaInoltraMessaggio)
  // Non rimuovere elementi dentro #chatCopiaInoltraMessaggio
  $listaChatInoltro.find('> p:not(#chatCopiaInoltraMessaggio), > ul, > button').remove();
  
  // Ripristina il contenuto di #chatCopiaInoltraMessaggio solo se era stato salvato e non è vuoto
  if (contenutoMessaggio && $divMessaggio.length > 0) {
    $divMessaggio.html(contenutoMessaggio);
    console.log('Contenuto ripristinato in #chatCopiaInoltraMessaggio');
  } else {
    console.log('Contenuto non ripristinato - contenutoMessaggio:', contenutoMessaggio, 'divMessaggio.length:', $divMessaggio.length);
  }
  
  // Recupera l'ID della chat corrente (da cui parte il messaggio)
  const chatIDCorrente = $('#numChatMessaggio').val();
  
  // Recupera tutti i bottoni delle chat esistenti in .chat-singole
  const $bottoniChat = $('.chat-singole > .bottoneChat');
  
  // Crea il paragrafo iniziale
  let nuovoContenuto = '<p>Scegli la chat a cui inoltrare:</p>';
  
  // Costruisci l'elenco delle chat
  if ($bottoniChat.length > 0) {
    nuovoContenuto += '<ul class="list-unstyled">';
    
    $bottoniChat.each(function() {
      const $bottone = $(this);
      const onclickOriginale = $bottone.attr('onclick');
      
      // Estrai l'ID della chat dall'onclick originale
      // Il formato è: caricaContanutoChat(chatID, ...)
      const match = onclickOriginale ? onclickOriginale.match(/caricaContanutoChat\((\d+),/) : null;
      if (match && match[1]) {
        const chatID = match[1];
        
        // Escludi la chat corrente dalla lista
        if (chatID === chatIDCorrente) {
          return; // Salta questa chat
        }
        
        // Estrai il nome della chat dallo span dentro il bottone (escludendo quelli con classi specifiche)
        const $spanNome = $bottone.find('> span').not('.font-12').not('.ms-auto').first();
        const nomeChat = $spanNome.length > 0 ? $spanNome.text().trim() : 'Chat ' + chatID;
        
        // Aggiungi la chat all'elenco
        nuovoContenuto += '<li class="mb-2">';
        nuovoContenuto += '<label class="d-flex align-items-center">';
        nuovoContenuto += '<input type="checkbox" class="me-2" name="chatInoltro[]" value="' + chatID + '" onchange="inoltraMessaggioAChat(' + chatID + ', this)">';
        nuovoContenuto += '<span>' + nomeChat + '</span>';
        nuovoContenuto += '</label>';
        nuovoContenuto += '</li>';
      }
    });
    
    nuovoContenuto += '</ul>';
    nuovoContenuto += '<button type="button" class="btn btn-verde" onclick="eseguiInoltroMessaggi()">Inoltra</button>';
  } else {
    nuovoContenuto += '<p class="mb-0"><em>Non ci sono chat disponibili</em></p>';
  }
  
  // Aggiungi il nuovo contenuto dopo il div#chatCopiaInoltraMessaggio (se esiste) o direttamente nel div
  if ($divMessaggio.length > 0) {
    $divMessaggio.after(nuovoContenuto);
    console.log('Contenuto aggiunto dopo #chatCopiaInoltraMessaggio');
  } else {
    $listaChatInoltro.append(nuovoContenuto);
    console.log('Contenuto aggiunto direttamente in #listaChatInoltro');
  }
  
  // Mostra #listaChatInoltro rimuovendo la classe d-none
  $listaChatInoltro.removeClass('d-none');
  
  console.log('mostraListaChatInoltro() - FINE');
}

function inoltraMessaggioAChat(chatID, checkboxElement) {
  // Se il checkbox non è selezionato, nascondi la lista se non ci sono altre checkbox selezionate
  if (checkboxElement && !checkboxElement.checked) {
    const checkboxSelezionate = $('#listaChatInoltro input[type="checkbox"]:checked');
    if (checkboxSelezionate.length === 0) {
      $('#listaChatInoltro').addClass('d-none');
    }
    return;
  }
  
  // La funzione eseguiInoltroMessaggi() gestisce l'inoltro quando si clicca sul bottone "Inoltra"
  // Questa funzione serve solo per gestire la visibilità della lista quando si seleziona/deseleziona un checkbox
}

function eseguiInoltroMessaggi() {
  // Recupera le chat selezionate
  const chatSelezionate = [];
  $('#listaChatInoltro input[type="checkbox"]:checked').each(function() {
    chatSelezionate.push($(this).val());
  });
  
  if (chatSelezionate.length === 0) {
    alert('Seleziona almeno una chat per inoltrare il messaggio');
    return;
  }
  
  // Recupera il contenuto del messaggio da inoltrare
  const contenutoMessaggio = $('#chatCopiaInoltraMessaggio').html();
  
  if (!contenutoMessaggio || contenutoMessaggio.trim() === '') {
    alert('Nessun messaggio da inoltrare. Prima seleziona un messaggio da inoltrare.');
    return;
  }
  
  // Recupera il nonce
  const nonce = $('#invia-messaggio-nonce').val();
  const autore = $('#my-user-id').val();
  const nomeAutore = $('#my-user-name').val();
  
  // Chiamata AJAX per inoltrare il messaggio
  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/inoltra-messaggi.php",
    dataType: "json",
    data: {
      chatIDsP: chatSelezionate,
      contenutoMessaggioP: contenutoMessaggio,
      autoreP: autore,
      nomeAutoreP: nomeAutore,
      _wpnonce: nonce,
    },
    success: function (result) {
      if (result && result.success) {
        console.log("Messaggi inoltrati:", result);
        alert('Messaggio inoltrato con successo a ' + chatSelezionate.length + ' chat');
        
        // Chiudi la modale e nascondi la lista
        const modalElement = document.getElementById('messaggioSettings');
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
          modal.hide();
        }
        $('#listaChatInoltro').addClass('d-none');
      } else {
        const errorMessage = (result && result.data && result.data.message) ? result.data.message : 'Errore durante l\'inoltro del messaggio.';
        console.error("Errore inoltro messaggi:", errorMessage);
        alert("Errore: " + errorMessage);
      }
    },
    error: function (xhr, status, error) {
      console.error("Errore inoltro messaggi:", xhr.responseText);
      let errorMessage = "Errore durante l'inoltro del messaggio. Prova a ricaricare la pagina.";
      if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
        errorMessage = xhr.responseJSON.data.message;
      } else {
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.log("Response is not valid JSON:", xhr.responseText);
        }
      }
      alert("Errore: " + errorMessage);
    },
  });
}

function registraRispondiMessaggio() {
  // Recupera i valori dagli input hidden
  const chatID = $('#numChatMessaggio').val();
  const messaggioId = $('#numMessaggio').val();
  if (!messaggioId) {
    alert('Errore: ID messaggio non trovato');
    return;
  }
  const autore = $('#my-user-id').val();
  const nomeAutore = $('#my-user-name').val();
  const chatTipo = $('#chat-tipo').val();
  
  // Recupera il contenuto dalla textarea
  const msg = $("#modificaMessaggio").val();
  
  if (!msg || msg.trim() === '') {
    alert('Il messaggio non può essere vuoto');
    return;
  }

  const nonce = $('#invia-messaggio-nonce').val();
  const msgFormattato = formattaTesto(msg);
  // Recupera il testo da #testoMessaggioRispondi e prendi solo la prima riga
  const testoRispondi = $("#testoMessaggioRispondi").text();
  const primaRigaTesto = testoRispondi.split('\n')[0] || testoRispondi.split('\r')[0] || testoRispondi;
  // Trova il messaggio a cui si sta rispondendo usando l'id
  const $messaggioOriginale = $('#' + messaggioId);
  if ($messaggioOriginale.length === 0) {
    alert('Messaggio originale non trovato');
    return;
  }
  // Recupera il nome dell'autore dal messaggio originale (dall'elemento small em)
  const nomeAutoreOriginale = $messaggioOriginale.find(".nomeAutoreMsg em").first().text().trim() || "";
  // Conta quanti elementi .messaggio esistono già
  const numeroMessaggiEsistenti = $("#contenutoChat > .messaggio").length;
  const nuovoIdMessaggio = "msg" + (numeroMessaggiEsistenti + 1);
  
  if (chatTipo == "s") {
    nuovoMessaggio =
      '<div id="' +
      nuovoIdMessaggio +
      '" class="messaggio position-relative"><button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button><a class="risposta" href="#' +
      messaggioId +
      '"><i class="ph-bold ph-arrow-bend-up-left font-14 me-2"></i>' +
      nomeAutoreOriginale +
      ": " +
      primaRigaTesto +
      '</a><p class="autore d-none mb-0">' +
      autore +
      '</p><p class="nomeAutoreMsg mb-0 font-10 d-none"><em>' +
      nomeAutore +
      "</em></p><p class='msgContenuto'>" +
      msgFormattato +
      "</p></div>";
  } else {
    nuovoMessaggio =
      '<div id="' +
      nuovoIdMessaggio +
      '" class="messaggio position-relative"><button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button><a class="risposta" href="#' +
      messaggioId +
      '"><i class="ph-bold ph-arrow-bend-up-left font-14 me-2"></i>' +
      nomeAutoreOriginale +
      ": " +
      primaRigaTesto +
      '</a><p class="autore d-none mb-0">' +
      autore +
      "</p><p class='nomeAutoreMsg mb-0 font-10'><em>" +
      nomeAutore +
      "<br></em></p><p class='msgContenuto'>" +
      msgFormattato +
      "</p></div>";
  }
  
  if ($("#contenutoChat").text() == "Non ci sono ancora messaggi") {
    $("#contenutoChat").html(nuovoMessaggio);
  } else {
    $("#contenutoChat").append(nuovoMessaggio);
  }
  
  // Rimuovi la classe .tuo da tutti gli elementi .messaggio prima di salvare il contenuto
  $("#contenutoChat > .messaggio").each(function() {
    $(this).removeClass("tuo");
  });
  
  nuovoContenutoChat = $("#contenutoChat").html();
  
  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/aggiorna-contenuto-chat.php",
    data: {
      chatIDP: chatID,
      contenutoP: nuovoContenutoChat,
      idAutoreP: autore,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Messaggio di risposta inviato:", result);
      // Chiudi la modale
      const modalElement = document.getElementById('messaggioSettings');
      const modal = bootstrap.Modal.getInstance(modalElement);
      if (modal) {
        modal.hide();
      }
      // Svuota la textarea
      $("#modificaMessaggio").val("");
      // Riapplica le classi .tuo
      verificaProprietaMessaggi(autore);
    },
    error: function (xhr, status, error) {
      console.error("Errore invio messaggio di risposta:", xhr.responseText);
      let errorMessage = "Errore durante l'invio del messaggio di risposta. Prova a ricaricare la pagina.";
      if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
        errorMessage = xhr.responseJSON.data.message;
      } else {
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.data && response.data.message) {
            errorMessage = response.data.message;
          }
        } catch (e) {
          console.log("Response is not valid JSON:", xhr.responseText);
        }
      }
      alert("Errore: " + errorMessage);
    },
  });
}

function verificaProprietaMessaggi(id) {
  $(".messaggio").each(function () {
    if ($(this).find(".autore").text() == id) {
      $(this).addClass("tuo");
    } else {
      $(this).removeClass("tuo");
    }
  });
}
// INIZIO MARKDOWN TO HTML
function formattaTesto(msg) {
  if (typeof msg !== "string") {
    return msg;
  }

  const righe = msg.split(/\r?\n/);
  const parti = [];
  let inElenco = false;
  let inElencoOrdinato = false;

  const chiudiElenco = () => {
    if (inElenco) {
      parti.push("</ul>");
      inElenco = false;
    }
  };

  const chiudiElencoOrdinato = () => {
    if (inElencoOrdinato) {
      parti.push("</ol>");
      inElencoOrdinato = false;
    }
  };

  righe.forEach((riga) => {
    const voceElenco = riga.match(/^-\s+(.*)$/);
    const voceElencoOrdinato = riga.match(/^\d+\.\s+(.*)$/);
    
    if (voceElencoOrdinato) {
      chiudiElenco();
      if (!inElencoOrdinato) {
        parti.push("<ol>");
        inElencoOrdinato = true;
      }
      parti.push("<li>" + voceElencoOrdinato[1] + "</li>");
    } else if (voceElenco) {
      chiudiElencoOrdinato();
      if (!inElenco) {
        parti.push("<ul>");
        inElenco = true;
      }
      parti.push("<li>" + voceElenco[1] + "</li>");
    } else {
      chiudiElenco();
      chiudiElencoOrdinato();
      parti.push(riga);
    }
  });
  chiudiElenco();
  chiudiElencoOrdinato();

  let testoFormattato = parti.join("\n");
  testoFormattato = testoFormattato.replace(/\*(\S(?:.*?\S)?)\*/g, function (_match, contenuto) {
    return "<strong>" + contenuto + "</strong>";
  });
  testoFormattato = testoFormattato.replace(/_(\S(?:.*?\S)?)_/g, function (_match, contenuto) {
    return "<em>" + contenuto + "</em>";
  });
  testoFormattato = testoFormattato.replaceAll("\n", "<br>");
  testoFormattato = testoFormattato
    .replace(/<ul><br>/g, "<ul>")
    .replace(/<br><\/ul>/g, "</ul>")
    .replace(/<ol><br>/g, "<ol>")
    .replace(/<br><\/ol>/g, "</ol>")
    .replace(/<li>(.*?)<\/li><br>/g, "<li>$1</li>");

  return testoFormattato;
}
// FINE MARKDOWN TO HTML

// INIZIO HTML TO MARKDOWN
function daHtmlaMarkdown(html) {
  if (typeof html !== "string") {
    return html;
  }

  let markdown = html;

  // Converti gli elenchi ordinati: <ol><li>elemento</li></ol> → 1. elemento
  // Processa prima gli elenchi ordinati
  markdown = markdown.replace(/<ol>(.*?)<\/ol>/g, function(match, contenutoOl) {
    let counter = 1;
    let risultato = contenutoOl.replace(/<li>(.*?)<\/li>/g, function(matchLi, contenutoLi) {
      contenutoLi = contenutoLi.replace(/<br\s*\/?>/gi, " ");
      return counter++ + ". " + contenutoLi.trim() + "\n";
    });
    return risultato;
  });

  // Converti gli elenchi puntati: <ul><li>elemento</li></ul> → - elemento
  // Gestisci elenchi multipli e annidati
  markdown = markdown.replace(/<ul>/g, "");
  markdown = markdown.replace(/<\/ul>/g, "");
  markdown = markdown.replace(/<li>(.*?)<\/li>/g, function(match, contenuto) {
    // Rimuovi eventuali <br> all'interno del contenuto della lista
    contenuto = contenuto.replace(/<br\s*\/?>/gi, " ");
    return "- " + contenuto.trim() + "\n";
  });

  // Converti <br> in newline (ma gestisci i casi speciali)
  markdown = markdown.replace(/<br\s*\/?>/gi, "\n");

  // Converti <strong>contenuto</strong> in *contenuto*
  markdown = markdown.replace(/<strong>(.*?)<\/strong>/gi, function(match, contenuto) {
    return "*" + contenuto + "*";
  });

  // Converti <em>contenuto</em> in _contenuto_
  markdown = markdown.replace(/<em>(.*?)<\/em>/gi, function(match, contenuto) {
    return "_" + contenuto + "_";
  });

  // Pulisci spazi multipli e newline multiple (ma mantieni almeno una newline tra paragrafi)
  markdown = markdown.replace(/\n{3,}/g, "\n\n");
  markdown = markdown.trim();

  return markdown;
}
// FINE HTML TO MARKDOWN

//FINE CHAT
//SISTEMA POSIZIONI
function eliminaPosizione(elm) {
  posDaElim = "#pos_" + elm;
  $(posDaElim).remove();
  ricalcolaPosizioni();
}

function aggiungiPosizione(num) {
  nuovoNum = num + 1;
  nomeNuovaPos = $(".aggPosNome").val();
  dataNuovaPosiz = $(".aggPosData").val();
  dataNuovaPos = dataNuovaPosiz.replaceAll("-", "/");
  nuovaPos = '<div id="pos_' + nuovoNum + '" class="posizione col-12 border-bottom mb-3 pb-2 d-flex justify-content-start align-items-center"><button type="button" class="bottoncino-rosso font-20 me-3" onclick="eliminaPosizione(' + nuovoNum + ')"><i class="ph ph-x"></i></button><span class="posNome me-2 font-700">' + nomeNuovaPos + '</span> dal <span class="posData ms-2">' + dataNuovaPos + '</span></div>';
  $("#posContainer").prepend(nuovaPos);
  $(".aggPosNome").val("");
  $(".aggPosData").val("");
  ricalcolaPosizioni();
}

function ricalcolaPosizioni() {
  nuovePos = "";
  nuoveDatePos = "";
  $(".posizione").each(function () {
    nuovaPos = $(this).find(".posNome").text();
    if (!nuovePos) {
      // alert("nuovePos vuota: "+nuovePos);
      nuovePos += nuovaPos;
    } else {
      // alert("nuovePos piena: "+nuovePos);
      nuovePos += ","+nuovaPos;
    }
    nuovaDatePos = $(this).find(".posData").text();
    if (!nuoveDatePos) {
      nuoveDatePos += nuovaDatePos;
    } else {
      nuoveDatePos += ","+nuovaDatePos;
    }
  });
  // alert(nuovePos+" e "+nuoveDatePos);
  $("input[name='modPosizioniRisorsa']").val(nuovePos);
  $("input[name='modPosizioniDateRisorsa']").val(nuoveDatePos);
}


//SISTEMA RAGIONI SOCIALI
function eliminaRagSoc(elm) {
  posDaElim = "#rag_" + elm;
  $(posDaElim).remove();
  ricalcolaRagSoc();
}

function aggiungiRagioniSociali(num) {
  nuovoNum = num + 1;
  nomeNuovaPos = $(".aggRagSocNome").val();
  dataNuovaPosiz = $(".aggRagSocData").val();
  if (nomeNuovaPos !="" && dataNuovaPosiz!="") {
    dataNuovaPos = dataNuovaPosiz.replaceAll("-", "/");
    ////
    var selectElement = document.getElementById("aggRagSocNome");
    var indiceSelezionato = selectElement.selectedIndex;
    var testoSelezionato = selectElement.options[indiceSelezionato].text;
    //////
    nuovaPos = '<div id="rag_' + nuovoNum + '" class="ragSoc col-12 border-bottom mb-3 pb-2 d-flex justify-content-start align-items-center"><button type="button" class="bottoncino-rosso font-20 me-3" onclick="eliminaRagSoc(' + nuovoNum + ')"><i class="ph ph-x"></i></button><span class="ragSocNome d-none">' +  nomeNuovaPos + '</span><span class="me-2 font-700">' + testoSelezionato + '</span> dal <span class="ragSocData ms-2">' + dataNuovaPos + '</span></div>';
    $("#ragSocContainer").prepend(nuovaPos);
    $(".aggRagSocNome").val("");
    $(".aggRagSocData").val("");
    ricalcolaRagSoc();
  }
}

function ricalcolaRagSoc() {
  nuovePos = "";
  nuoveDatePos = "";
  $(".ragSoc").each(function () {
    nuovaPos = $(this).find(".ragSocNome").text();
    if (!nuovePos) {
      // alert("nuovePos vuota: "+nuovePos);
      nuovePos += nuovaPos;
    } else {
      // alert("nuovePos piena: "+nuovePos);
      nuovePos += ","+nuovaPos;
    }
    nuovaDatePos = $(this).find(".ragSocData").text();
    if (!nuoveDatePos) {
      nuoveDatePos += nuovaDatePos;
    } else {
      nuoveDatePos += ","+nuovaDatePos;
    }
  });
  // alert(nuovePos+" e "+nuoveDatePos);
  $("input[name='modRagSocRisorsa']").val(nuovePos);
  $("input[name='modRagSocDateRisorsa']").val(nuoveDatePos);
}

$("#selCambiaClienteFormaz").change(function () {
  valore = $("#selCambiaClienteFormaz").val();
  // alert(valore);
  if (valore && valore!="") {
    $("#nuovoCli").val(valore);
    $("#btnCambiaClienteFormaz").toggle();
  }
});
function modFormazTit() {
  nuovoTit = $("#formazTit").val();
  $("#modFormazTit").val(nuovoTit);
}

function avviaTimer() {
  let tempo = setInterval(iniziaTimer, 100);// settare a 1000
  $("#btnChiudiSessione").removeClass("d-none");
  $("#btnAvviaSessione").addClass("d-none");
  $("#btnChiudiSessione").click(function () {
    alert("Sessione terminata");
    clearInterval(tempo);
    resettaTimer();
  });
}

function resettaTimer() {
  $("#oreRuntime").text(0);
  $("#minRuntime").text(0);
  $("#secRuntime").text(0);
  $("#btnChiudiSessione").addClass("d-none");
  $("#btnAvviaSessione").removeClass("d-none");
  aggiungiSessione();
}

function aggiungiSessione() {
  frmId = $("#fid").val();
  numPack = $("#qualePack").val();
  durataSess = $("#durataPack").val();
  collabSess = $("#sessNomeColl").val();
  durataSessN = Number(durataSess);
  // alert(durataSessN);
  if (durataSessN>0) {
    indirizzo = siteBaseUrl + "/aggiungi-sessione?fid=" + frmId + "&np=" + numPack + "&dur=" + durataSess + "&col=" + collabSess;
    location.href = indirizzo;
  }
}

function iniziaTimer() {
  var secTxt = $("#secRuntime").text();
  var minTxt = $("#minRuntime").text();
  var oreTxt = $("#oreRuntime").text();
  sec = Number(secTxt);
  min = Number(minTxt);
  ore = Number(oreTxt);
  sec++;
  if (sec == 60) {
    sec = 0;
    min++;
    if (min == 60) {
      min = 0;
      ore++;
    }
    durataPack = $("#durataPack").val();
    durataPackN = Number(durataPack);
    durataPackN = durataPackN + 1;
    $("#durataPack").val(durataPackN);
    erogaMinuto();
  }
  $("#oreRuntime").text(ore);
  $("#minRuntime").text(min);
  $("#secRuntime").text(sec);
}

function avviaSess(elm) {
  pacc = "#pacc_" + elm;
  $("#qualePack").val(elm);
  //alert(pacc);
  //cerco i valori
  nome = $(pacc).find(".paccNome").text();
  durata = $(pacc).find(".paccSec").text();
  durataMin = $(pacc).find(".totMin").text();
  erogato = $(pacc).find(".paccErog").text();
  erogatoMin = $(pacc).find(".totErog").text();
  restanti = $(pacc).find(".paccRest").text();
  restantiMin = $(pacc).find(".totRest").text();
  // alert("EROGATO "+erogato+" - "+erogatoMin);
  //visualizzo i valori
  $("#sessNomePaccV").text(nome);
  $("#sessNomePacc").val(nome);
  $("#sessDurataV").text(durata);
  $("#sessDurata").val(durataMin);
  $("#sessErogatoV").text(erogato);
  $("#sessErogato").val(erogatoMin);
  $("#sessRestV").text(restanti);
  $("#sessRest").val(restantiMin);
}

function erogaMinuto() {
  frmId = $("#frmId").val();
  minTuttiPack = $("#formazElencoErogatoPack").val();
  qualePack = $("#qualePack").val();
  durataPack = $("#durataPack").val();
  //test per capire se raggiunto il limite
  durataPackN = Number(durataPack);
  durataMin = $("#sessDurata").val();
  durataMinN = Number(durataMin);
  erogatoMin = $("#sessErogato").val();
  erogatoMinN = Number(erogatoMin);
  durataTotSess = erogatoMinN + durataPackN;
  durataDelta = durataMinN - durataTotSess;
  // alert("delta: " + durataDelta);
  // alert("ciao");
  if (durataDelta < 6) {
    if (durataDelta == 0 || durataDelta < 0) {
      $("#quantoManca").html("<em class='text-rosso'>Pacchetto scaduto da "+durataDelta+" minuti</em>");
    } else {
      $("#quantoManca").html("<em class='text-arancione'>ATTENZIONE: "+durataDelta+" minuti al termine del pacchetto</em>");
    }
  }
  // alert("tot: " + durataMin + " - gia erog: " + durataTotSess);
  
  // alert("form: " + frmId + " - tutti i min:" + minTuttiPack + " - qualePack: " + qualePack + " - durataAtt: " + durataPack);
  $.ajax({
    type:'POST',
    url: themeBaseUrl + '/aggiorna-formazione.php',
    data: {
      frmIdP: frmId,
      minTuttiPackP: minTuttiPack,
      qualePackP:qualePack,
      durataPackP:durataPack,
    },
    success:function(result){
      // alert("ok - "+result);
    },
    error: function(status) {	
      alert("Errore dal server. Status: "+status+". Prova a ricaricare la pagina");
    }
  })
}

$("#selAggiungiCollaboratoreFormaz").change(function () {
  valore = $("#selAggiungiCollaboratoreFormaz").val();
  var selectElement = document.getElementById("selAggiungiCollaboratoreFormaz");
  var indiceSelezionato = selectElement.selectedIndex;
  var testoSelezionato = selectElement.options[indiceSelezionato].text;
  // alert(valore);
  if (valore && valore!="") {
    $("#nomeCollaboratore").text(testoSelezionato);
    $("#nuovoCollaboratore").val(valore);
    $("#btnAggiungiCollaboratoreFormaz").toggle();
  }
});

function aggiungiItemAElenco(item, elenco, campo,modo) {
  jitem = "#" + item;
  jelenco = "#" + elenco;
  jcampo = "#" + campo;
  elencoCampo = $(jcampo).val();
  valore = $(jitem).val();
  jcampoArray = $(jcampo).val().split(",");
  var presente = false;
  for (let i = 0; i < jcampoArray.length; i++) {
    if (jcampoArray[i]==valore) {
      presente = true;
      $(jitem).val("");
      alert("Utente già presente nell'elenco");
      return;
    }
  }
  if (presente == false) {
    if (modo =="nuovo") {
    jcampoArray.push(valore);
    $(jcampo).val(jcampoArray.join(","));
    var selectElement = document.getElementById(item);
    var indiceSelezionato = selectElement.selectedIndex;
    var testoSelezionato = selectElement.options[indiceSelezionato].text;
    // alert(valore);
    bottone =
      "<div class='partecipante d-flex justify-content-between align-items-center bg-light border-bottom p-2'>" +
      "<button id='btnNoAmministratore" + valore + "' type='button' onclick='commutaAmministratore(" +
      valore +
      ",\"nuovaChatGruppoAmministratori\")' class='bottoncino-arancione me-3 d-none'><i class='ph ph-crown-simple'></i></button>" +
      "<button id='btnSiAmministratore" + valore + "' type='button' onclick='commutaAmministratore(" +
      valore +
      ",\"nuovaChatGruppoAmministratori\")' class='bottoncino-grigio me-3'><i class='ph ph-crown-simple'></i></button>"+
      testoSelezionato +
      "<button id='btnDivietoScrittura" + valore + "' type='button' title='Può scrivere' onclick='commutaDivietoScrittura(" + valore + ",\"nuovaChatGruppoDivietoScrittura\")' class='bottoncino-verde ms-auto'><i class='ph ph-pencil'></i></button>" +
      "<button id='btnPermessoScrittura" + valore + "' type='button' title='Non può scrivere' onclick='commutaDivietoScrittura(" + valore + ",\"nuovaChatGruppoDivietoScrittura\")' class='bottoncino-grigio ms-auto d-none'><i class='ph ph-pencil-slash'></i></button>" +
      "<button type='button' class='bottoncino-rosso ms-3' onclick='eliminaItemAElenco(" +valore +",\"nuovaChatGruppoPartecipanti\",this,\"nuovaChatGruppoDivietoScrittura\",\"nuovaChatGruppoAmministratori\")'><i class='ph ph-x'></i></button>" +
      "</div>";
    $(jelenco).append(bottone);
    $(jitem).val("");
    } else {
      jcampoArray.push(valore);
    $(jcampo).val(jcampoArray.join(","));
    var selectElement = document.getElementById(item);
    var indiceSelezionato = selectElement.selectedIndex;
    var testoSelezionato = selectElement.options[indiceSelezionato].text;
    // alert(valore);
    bottone =
      "<div class='partecipante d-flex justify-content-between align-items-center bg-light border-bottom p-2'>" +
      "<button id='btnNoAmministratore" + valore + "' type='button' onclick='commutaAmministratore(" +
      valore +
      ",\"modificaChatGruppoAmministratori\")' class='bottoncino-arancione me-3 d-none'><i class='ph ph-crown-simple'></i></button>" +
      "<button id='btnSiAmministratore" + valore + "' type='button' onclick='commutaAmministratore(" +
      valore +
      ",\"modificaChatGruppoAmministratori\")' class='bottoncino-grigio me-3'><i class='ph ph-crown-simple'></i></button>"+
      testoSelezionato +
      "<button id='btnDivietoScrittura" + valore + "' type='button' title='Può scrivere' onclick='commutaDivietoScrittura(" + valore + ",\"modificaChatGruppoDivietoScrittura\")' class='bottoncino-verde ms-auto'><i class='ph ph-pencil'></i></button>" +
      "<button id='btnPermessoScrittura" + valore + "' type='button' title='Non può scrivere' onclick='commutaDivietoScrittura(" + valore + ",\"modificaChatGruppoDivietoScrittura\")' class='bottoncino-grigio ms-auto d-none'><i class='ph ph-pencil-slash'></i></button>" +
      "<button type='button' class='bottoncino-rosso ms-3' onclick='eliminaItemAElenco(" +valore +",\"modificaChatGruppoPartecipanti\",this,\"modificaChatGruppoDivietoScrittura\",\"modificaChatGruppoAmministratori\")'><i class='ph ph-x'></i></button>" +
      "</div>";
    $(jelenco).append(bottone);
    $(jitem).val("");
  }
}
}

function commutaDivietoScrittura(item, campo) {
  // alert("commutaDivietoScrittura: " + item + " - " + campo);
  var jnuovaChatGruppoDivietoScrittura = $("#" + campo).val().split(",");
  var presente = false;
  for (let i = 0; i < jnuovaChatGruppoDivietoScrittura.length; i++) {
    if (jnuovaChatGruppoDivietoScrittura[i] == item) {
      jnuovaChatGruppoDivietoScrittura.splice(i, 1);
      presente = true;
      break;
    }
  }
  if (!presente) {
    jnuovaChatGruppoDivietoScrittura.push(item);
    $("#btnPermessoScrittura" + item).removeClass("d-none");
    $("#btnDivietoScrittura" + item).addClass("d-none");
  } else {
    $("#btnPermessoScrittura" + item).addClass("d-none");
    $("#btnDivietoScrittura" + item).removeClass("d-none");
  }
  $("#" + campo).val(jnuovaChatGruppoDivietoScrittura.join(","));
}

function commutaAmministratore(item, campo) {
  // alert("commutaAmministratore: " + item + " - " + campo);
  jelencoAdminArray = $("#" + campo).val().split(",");
  var presente = false;
  for (let i = 0; i < jelencoAdminArray.length; i++) {
    if (jelencoAdminArray[i]==item) {
      jelencoAdminArray.splice(i, 1);
      presente = true;
      break;
    }
  }
  if (presente == false) {
    // alert("Utente non presente nell'elenco");
    jelencoAdminArray.push(item);
    $("#btnNoAmministratore" + item).removeClass("d-none");
    $("#btnSiAmministratore" + item).addClass("d-none");
  } else {
    $("#btnNoAmministratore" + item).addClass("d-none");
    $("#btnSiAmministratore" + item).removeClass("d-none");
  }
  $("#" + campo).val(jelencoAdminArray.join(","));
}

function eliminaItemAElenco(item, campo, bottone,campoDivScrittura,campoAmministratori) {
  jcampo = "#" + campo;
  $(bottone).parent().remove();
  jcampoArray = $(jcampo).val().split(",");
  for (let i = 0; i < jcampoArray.length; i++) {
    if (jcampoArray[i] == item) {
      jcampoArray.splice(i, 1);
      break;
    }
  }
  $(jcampo).val(jcampoArray.join(","));
  // elimina item da campoDivScrittura se presente
  jcampoDivScrittura = "#" + campoDivScrittura;
  jcampoDivScritturaArray = $(jcampoDivScrittura).val().split(",");
  for (let i = 0; i < jcampoDivScritturaArray.length; i++) {
    if (jcampoDivScritturaArray[i] == item) {
      jcampoDivScritturaArray.splice(i, 1);
      $("#btnPermessoScrittura" + item).addClass("d-none");
      $("#btnDivietoScrittura" + item).removeClass("d-none");
      break;
    }
  }
  $(jcampoDivScrittura).val(jcampoDivScritturaArray.join(",")); 
  // elimina item da campoAmministratori se presente
  jcampoAmministratori = "#" + campoAmministratori;
  jcampoAmministratoriArray = $(jcampoAmministratori).val().split(",");
  for (let i = 0; i < jcampoAmministratoriArray.length; i++) {
    if (jcampoAmministratoriArray[i] == item) {
      jcampoAmministratoriArray.splice(i, 1);
      $("#btnNoAmministratore" + item).addClass("d-none");
      $("#btnSiAmministratore" + item).removeClass("d-none");
      break;
    }
  }
  $(jcampoAmministratori).val(jcampoAmministratoriArray.join(","));
}

function eliminaCollaboratoreFormaz (collId, collTit) {
    $("#eliminaNomeCollaboratore").text(collTit);
    $("#eliminaCollaboratore").val(collId);
}
function prendiHTML(elm,prodotto) {
  const length = quill.getLength();
  const html = quill.getSemanticHTML(0, length);
  $("#modprodContent").val(html);
  $(elm).addClass("d-none");
  
  // Get the nonce from the form
  const nonce = $('input[name="_wpnonce"]').val();
  
  // Debug: verifica che i dati siano presenti
  console.log('Debug - Prodotto ID:', prodotto);
  console.log('Debug - HTML Content:', html);
  console.log('Debug - Nonce:', nonce);
  
  $.ajax({
    type:'POST',
    url: themeBaseUrl + '/aggiorna-descrizione-prodotto.php',
    data: {
      modprodContent: html,
      prodottoP: prodotto,
      _wpnonce: nonce
    },
    success:function(result){
      console.log('Success:', result);
      // Mostra messaggio di successo
      const messageArea = document.getElementById('message-area');
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Descrizione aggiornata con successo!</div>';
        // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
        setTimeout(function() {
          location.reload();
        }, 2000);
      }
    },
    error: function(xhr, status, error) {	
      console.error('Error:', xhr.responseText);
      
      // Prova a parsare la risposta JSON per ottenere il messaggio di errore
      let errorMessage = 'Errore durante l\'aggiornamento. Prova a ricaricare la pagina.';
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        // Se non è JSON valido, usa il messaggio di default
        console.log('Response is not valid JSON:', xhr.responseText);
      }
      
      // Mostra messaggio di errore
      const messageArea = document.getElementById('message-area');
      if (messageArea) {
        messageArea.innerHTML = '<div class="alert alert-danger">' + errorMessage + '</div>';
      }
      alert("Errore dal server: " + errorMessage);
    }
  })
}

function prendiHTMLPrev(elm, preventivo) {
  const length = quill.getLength();
  const htmlFull = quill.getSemanticHTML(0, length);
  htmlPa = htmlFull.replaceAll("<p>", "");
  html = htmlPa.replaceAll("</p>", "<br>");
  $("#modprevContent").val(html);
  $(elm).addClass("d-none");

  // Get the nonce from the form
  const nonce = $('input[name="_wpnonce"]').val();

  // Debug: verifica che i dati siano presenti
  console.log("Debug - Preventivo ID:", preventivo);
  console.log("Debug - HTML Content:", html);
  console.log("Debug - Nonce:", nonce);

  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/aggiorna-descrizione-preventivo.php",
    data: {
      modprevContent: html,
      preventivoP: preventivo,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Success:", result);
      // Mostra messaggio di successo
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Introduzione aggiornata con successo!</div>';
        // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
        setTimeout(function () {
          location.reload();
        }, 2000);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error:", xhr.responseText);

      // Prova a parsare la risposta JSON per ottenere il messaggio di errore
      let errorMessage =
        "Errore durante l'aggiornamento. Prova a ricaricare la pagina.";
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        // Se non è JSON valido, usa il messaggio di default
        console.log("Response is not valid JSON:", xhr.responseText);
      }

      // Mostra messaggio di errore
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-danger">' + errorMessage + "</div>";
      }
      alert("Errore dal server: " + errorMessage);
    },
  });
}


function prendiHTMLPrevFinale(elm, preventivo) {
  const length = quillFinale.getLength();
  const htmlFull = quillFinale.getSemanticHTML(0, length);
  htmlPa = htmlFull.replaceAll("<p>", "");
  html = htmlPa.replaceAll("</p>", "<br>");
  $("#modprevContentFinale").val(html);
  $(elm).addClass("d-none");

  // Get the nonce from the specific form
  const nonce = $('#update-preventivo-finale-form input[name="_wpnonce"]').val();

  // Debug: verifica che i dati siano presenti
  console.log("Debug - Preventivo ID:", preventivo);
  console.log("Debug - HTML Content:", html);
  console.log("Debug - Nonce:", nonce);

  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/aggiorna-descrizione-preventivo-finale.php",
    data: {
      modprevContentFinale: html,
      preventivoP: preventivo,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Success:", result);
      // Mostra messaggio di successo
      const messageArea = document.getElementById("message-area-finale");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Nota finale aggiornata con successo!</div>';
        // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
        setTimeout(function () {
          location.reload();
        }, 2000);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error:", xhr.responseText);

      // Prova a parsare la risposta JSON per ottenere il messaggio di errore
      let errorMessage =
        "Errore durante l'aggiornamento. Prova a ricaricare la pagina.";
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        // Se non è JSON valido, usa il messaggio di default
        console.log("Response is not valid JSON:", xhr.responseText);
      }

      // Mostra messaggio di errore
      const messageArea = document.getElementById("message-area-finale");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-danger">' + errorMessage + "</div>";
      }
      alert("Errore dal server: " + errorMessage);
    },
  });
}

function prendiHTMLdescFatt(elm, fattura) {
  const length = quill.getLength();
  const html = quill.getSemanticHTML(0, length);
  $("#moddescrFattContent").val(html);
  $(elm).addClass("d-none");
  // alert(fattura);
  // Get tfatturahe nonce from the form
  const nonce = $('input[name="_wpnonce"]').val();

  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/aggiorna-descrizione-fattura.php",
    data: {
      moddescrFattContent: html,
      fatturaP: fattura,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Success:", result);
      // Mostra messaggio di successo
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Descrizione aggiornata con successo!</div>';
        // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
        setTimeout(function () {
          location.reload();
        }, 2000);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error:", xhr.responseText);

      // Prova a parsare la risposta JSON per ottenere il messaggio di errore
      let errorMessage =
        "Errore durante l'aggiornamento. Prova a ricaricare la pagina.";
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        // Se non è JSON valido, usa il messaggio di default
        console.log("Response is not valid JSON:", xhr.responseText);
      }

      // Mostra messaggio di errore
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-danger">' + errorMessage + "</div>";
      }
      alert("Errore dal server: " + errorMessage);
    },
  });
}

function preparaModificaNotaCorsista(corsista, formaz, nome) {
  $("#modificaNotaNomeCorsista").text(nome);
  $("#modNotaCorsistaId").val(corsista);
  $("#btnRegistraNotaCorsista").attr(
    "onclick",
    "prendiHTMLNotaCorsista(this," + corsista + "," + formaz + ")"
  );
  nota = "#corsistaNota_" + corsista + "_" + formaz;
  vecchiaNota = $(nota).html();
  $("#editor").find(".ql-editor").html(vecchiaNota);
}
function prendiHTMLNotaCorsista(elm, corsista, formaz) {
  const length = quill.getLength();
  const htmlText = quill.getSemanticHTML(0, length);
  // percorso = "#corsista_" + corsista + "_" + formaz + " .corsistaContent #corsistaNota_" + corsista + "_" + formaz;
  radice = "#corsista_" + corsista + "_" + formaz;
  corsistaContent =   ".corsistaContent";
  corsistaNota = "#corsistaNota_" + corsista + "_" + formaz;
  // alert("corsistaNota: " + corsistaNota);
  laNota = $(corsistaNota).html();
  // alert("laNota: " + laNota);
  if (laNota) {
    // alert("aggiorno nota");
    $(corsistaNota).html(htmlText);
  } else {
    // alert("<div id='corsistaNota_" + corsista + "_" + formaz + "'>" + htmlText + "</div>");
    $(radice).find(corsistaContent).append(
      "<div id='corsistaNota_" + corsista + "_" + formaz + "'>" + htmlText + "</div>"
    );
  }
  testoTot = $(radice).find(corsistaContent).html();
  $("#modNotaCorsistaContent").html(testoTot);
  $(elm).addClass("d-none");

  // Get the nonce from the form
  const nonce = $('input[name="_wpnonce"]').val();

  $.ajax({
    type: "POST",
    url: themeBaseUrl + "/modifica-nota-corsista.php",
    data: {
      modNotaCorsistaContent: testoTot,
      corsistaP: corsista,
      formazP: formaz,
      _wpnonce: nonce,
    },
    success: function (result) {
      console.log("Success:", result);
      // Mostra messaggio di successo
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Nota corsista aggiornata con successo!</div>';
        // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
        setTimeout(function () {
          location.reload();
        }, 2000);
      }
    },
    error: function (xhr, status, error) {
      console.error("Error:", xhr.responseText);

      // Prova a parsare la risposta JSON per ottenere il messaggio di errore
      let errorMessage =
        "Errore durante l'aggiornamento. Prova a ricaricare la pagina.";
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.data && response.data.message) {
          errorMessage = response.data.message;
        }
      } catch (e) {
        // Se non è JSON valido, usa il messaggio di default
        console.log("Response is not valid JSON:", xhr.responseText);
      }

      // Mostra messaggio di errore
      const messageArea = document.getElementById("message-area");
      if (messageArea) {
        messageArea.innerHTML =
          '<div class="alert alert-danger">' + errorMessage + "</div>";
      }
      alert("Errore dal server: " + errorMessage);
    },
  });
}
// function prendiHTMLPrevFinale(elm, preventivo) {
//   const length = quillFinale.getLength();
//   const html = quillFinale.getSemanticHTML(0, length);
//   $("#modprevContentFinale").val(html);
//   $(elm).addClass("d-none");

//   // Get the nonce from the specific form
//   const nonce = $('#update-preventivo-finale-form input[name="_wpnonce"]').val();

//   // Debug: verifica che i dati siano presenti
//   console.log("Debug - Preventivo ID:", preventivo);
//   console.log("Debug - HTML Content:", html);
//   console.log("Debug - Nonce:", nonce);

//   // Verifica che il nonce sia presente
//   if (!nonce) {
//     console.error('Nonce non trovato nel form');
//     alert('Errore di sicurezza: token non valido');
//     return;
//   }

//   // Verifica che il preventivo ID sia valido
//   if (!preventivo || preventivo <= 0) {
//     console.error('ID preventivo non valido:', preventivo);
//     alert('Errore: ID preventivo non valido');
//     return;
//   }

//   $.ajax({
//     type: "POST",
//     url: "/wp-content/themes/yon/aggiorna-descrizione-preventivo-finale.php",
//     data: {
//       modprevContentFinale: html,
//       preventivoP: preventivo,
//       _wpnonce: nonce,
//     },
//     success: function (result) {
//       console.log("Success:", result);
//       // Mostra messaggio di successo
//       const messageArea = document.getElementById("message-area-finale");
//       if (messageArea) {
//         messageArea.innerHTML =
//           '<div class="alert alert-success d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Nota finale aggiornata con successo!</div>';
//         // Ricarica la pagina dopo 2 secondi per mostrare le modifiche
//         setTimeout(function () {
//           location.reload();
//         }, 2000);
//       }
//     },
//     error: function (xhr, status, error) {
//       console.error("Error:", xhr.responseText);

//       // Prova a parsare la risposta JSON per ottenere il messaggio di errore
//       let errorMessage =
//         "Errore durante l'aggiornamento. Prova a ricaricare la pagina.";
//       try {
//         const response = JSON.parse(xhr.responseText);
//         if (response.data && response.data.message) {
//           errorMessage = response.data.message;
//         }
//       } catch (e) {
//         // Se non è JSON valido, usa il messaggio di default
//         console.log("Response is not valid JSON:", xhr.responseText);
//       }

//       // Mostra messaggio di errore
//       const messageArea = document.getElementById("message-area-finale");
//       if (messageArea) {
//         messageArea.innerHTML =
//           '<div class="alert alert-danger">' + errorMessage + "</div>";
//       }
//       alert("Errore dal server: " + errorMessage);
//     },
//   });
// }

// DRIVE cartelle file
function verificaUploadFile() {
  cartella = $("#cartellaID").val();
  if (cartella && cartella!="") {
    $('#btnCaricaAllegato').removeClass('d-none');
  }
}

/* FINE EASY LEADS */

// Funzione per aggiornare il contatore dei movimenti visualizzati
function updateMovementsCounter(newMovementsLoaded) {
    const counterElement = document.getElementById('movements-counter');
    const movementsDisplayedField = document.getElementById('movements-displayed');
    
    if (counterElement && movementsDisplayedField) {
        const currentDisplayed = parseInt(movementsDisplayedField.value);
        const totalMovements = document.getElementById('total-movements').value;
        const newDisplayed = currentDisplayed + newMovementsLoaded;
        
        // Aggiorna il campo nascosto
        movementsDisplayedField.value = newDisplayed;
        
        // Aggiorna il testo del contatore
        counterElement.textContent = `${newDisplayed}/${totalMovements} movimenti`;
    }
}

// Funzione per caricare altri movimenti via AJAX
function loadMoreMovements() {
    const button = document.getElementById('load-more-movements');
    if (!button) return;
    
    const offset = parseInt(button.getAttribute('data-offset'));
    const total = parseInt(button.getAttribute('data-total'));
    
    // Mostra indicatore di caricamento
    button.innerHTML = '<i class="ph ph-spinner ph-spin"></i> Caricamento...';
    button.disabled = true;
    
    // Prepara i dati per la richiesta AJAX
    const formData = new FormData();
    formData.append('action', 'load_more_movements');
    formData.append('offset', offset);
    formData.append('ruolo', document.getElementById('user-role').value || '');
    formData.append('user_id', document.getElementById('user-id').value || '');
    formData.append('nonce', document.getElementById('load-more-nonce').value);
    
    // Effettua la richiesta AJAX
    fetch('/?action=load_more_movements', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Debug: mostra la risposta raw
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        // Verifica che la risposta sia OK
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Verifica che il content-type sia JSON
        const contentType = response.headers.get('content-type');
        console.log('Content-Type:', contentType);
        
        if (!contentType || !contentType.includes('application/json')) {
            // Se non è JSON, mostra il testo della risposta per debug
            return response.text().then(text => {
                console.error('Response is not JSON. Raw response:', text);
                throw new Error('Response is not JSON');
            });
        }
        
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Aggiorna il contatore dei movimenti visualizzati
            updateMovementsCounter(data.data.movements_loaded);
            
            // Rimuovi la riga del bottone
            const loadMoreRow = document.getElementById('load-more-row');
            if (loadMoreRow) {
                loadMoreRow.remove();
            }
            
            // Aggiungi i nuovi movimenti alla tabella
            const tbody = document.querySelector('table tbody');
            if (tbody && data.data.html) {
                tbody.insertAdjacentHTML('beforeend', data.data.html);
            }
            
            // Se ci sono ancora movimenti da caricare, aggiungi di nuovo il bottone
            if (data.data.has_more) {
                const newRow = document.createElement('tr');
                newRow.id = 'load-more-row';
                newRow.innerHTML = `
                    <td colspan="16" class="text-center py-3">
                        <button type="button" id="load-more-movements" class="btn btn-primary" 
                                data-offset="${data.data.next_offset}" data-total="${data.data.total}">
                            Carica altri 50 movimenti
                        </button>
                    </td>
                `;
                tbody.appendChild(newRow);
                
                // Aggiungi di nuovo l'event listener al nuovo bottone
                document.getElementById('load-more-movements').addEventListener('click', loadMoreMovements);
            }
        } else {
            console.error('Errore nel caricamento dei movimenti:', data);
            alert('Errore nel caricamento dei movimenti: ' + (data.data || 'Errore sconosciuto'));
        }
    })
    .catch(error => {
        console.error('Errore nella richiesta AJAX:', error);
        alert('Errore nella richiesta. Riprova.');
    })
    .finally(() => {
        // Ripristina il bottone originale se ancora presente
        const currentButton = document.getElementById('load-more-movements');
        if (currentButton) {
            currentButton.innerHTML = 'Carica altri 50 movimenti';
            currentButton.disabled = false;
        }
    });
}

// Aggiungi l'event listener quando il DOM è caricato
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreButton = document.getElementById('load-more-movements');
    if (loadMoreButton) {
        loadMoreButton.addEventListener('click', loadMoreMovements);
    }
});

/**
 * Calcola l'IVA del movimento e valorizza nuovoMovIVA.
 * Usata da elenco-movimenti.php (#nuovoMov) e contratto.php (#nuovoMovContratto); i campi hanno gli stessi id.
 */
function calcolaIVAMov() {
    var euro = parseFloat(jQuery("#nuovoMovImporto").val()) || 0;
    var centesimi = parseFloat(jQuery("#nuovoMovImportoCent").val()) || 0;
    var percentualeIVA = parseFloat(jQuery("#nuovoMovTipoIVA").val());
    var importo = euro + (centesimi / 100);
    if (!importo || importo <= 0 || isNaN(importo)) {
        alert("Attenzione: devi prima inserire un valore nel campo Importo!");
        jQuery("#nuovoMovTipoIVA").val("");
        return false;
    }
    if (percentualeIVA === null || percentualeIVA === undefined || isNaN(percentualeIVA)) {
        jQuery("#nuovoMovIVA").val("");
        return false;
    }
    var ivaCalcolata = (importo * percentualeIVA) / 100;
    ivaCalcolata = Math.round(ivaCalcolata * 100) / 100;
    jQuery("#nuovoMovIVA").val(ivaCalcolata.toFixed(2));
}

/**
 * Valida il form "nuovo movimento" e lo invia se tutto ok.
 * Usata da elenco-movimenti.php (form name="registraNuovoMov") e contratto.php (form name="registraNuovoMovContratto").
 */
function validaFormNuovoMov() {
    var dataInserimento = jQuery("input[name='nuovoMovDataInserimento']").val();
    var destinatario = jQuery("input[name='nuovoMovDestinatario']").val();
    var nuovoMovRagSoc = jQuery("select[name='nuovoMovRagSoc']").val();
    if (nuovoMovRagSoc === undefined || nuovoMovRagSoc === '') {
        nuovoMovRagSoc = jQuery("input[name='nuovoMovRagSoc']").val();
    }
    var destinatarioTipo = jQuery("input[name='nuovoMovDestinatarioTipo']").val();
    var nuovoMovTipo = jQuery("select[name='nuovoMovTipo']").val();
    if (nuovoMovTipo === undefined || nuovoMovTipo === '') {
        nuovoMovTipo = jQuery("input[name='nuovoMovTipo']").val();
    }
    var importo = jQuery("#nuovoMovImporto").val();
    var tipoIVA = jQuery("#nuovoMovTipoIVA").val();
    var iva = jQuery("#nuovoMovIVA").val();
    var campiMancanti = [];
    if (!dataInserimento || dataInserimento.trim() === "") {
        campiMancanti.push("Data inserimento");
    }
    if (!nuovoMovRagSoc || (typeof nuovoMovRagSoc === 'string' && nuovoMovRagSoc.trim() === "")) {
        campiMancanti.push("Ragione sociale");
    }
    if (!nuovoMovTipo || (typeof nuovoMovTipo === 'string' && nuovoMovTipo.trim() === "")) {
        campiMancanti.push("Tipo");
    }
    if (!destinatario || destinatario.trim() === "") {
        campiMancanti.push("Destinatario (Cliente o...)");
    }
    if (!destinatarioTipo || destinatarioTipo.trim() === "") {
        campiMancanti.push("Destinatario (...Risorsa)");
    }
    if (!importo || importo.trim() === "" || parseFloat(importo) <= 0) {
        campiMancanti.push("Importo");
    }
    if (!tipoIVA || tipoIVA.trim() === "") {
        campiMancanti.push("Percentuale IVA");
    }
    if (!iva || iva.trim() === "" || parseFloat(iva) < 0) {
        campiMancanti.push("IVA");
    }
    if (campiMancanti.length > 0) {
        var messaggio = "Attenzione! I seguenti campi sono obbligatori:\n\n";
        messaggio += "- " + campiMancanti.join("\n- ");
        messaggio += "\n\nCompila tutti i campi obbligatori prima di procedere.";
        alert(messaggio);
        return false;
    }
    var form = document.registraNuovoMov || document.registraNuovoMovContratto;
    if (form) {
        form.submit();
    }
}

/**
 * Chiamata dal click su "Aggiungi ai movimenti" nella pagina contratto.
 * Apre la modale #nuovoMovContratto (i campi verranno popolati in seguito).
 * @param {HTMLElement} btn - Il bottone cliccato
 */
function aggiungiAiMovimentiContratto(btn) {
    var modalEl = document.getElementById('nuovoMovContratto');
    if (modalEl) {
        // Data odierna per nuovoMovDataInserimento (formato YYYY-MM-DD per input type="date")
        var oggi = new Date();
        var anno = oggi.getFullYear();
        var mese = ('0' + (oggi.getMonth() + 1)).slice(-2);
        var giorno = ('0' + oggi.getDate()).slice(-2);
        var dataOdierna = anno + '-' + mese + '-' + giorno;
        var campoDataInserimento = modalEl.querySelector('#nuovoMovDataInserimento') || document.getElementById('nuovoMovDataInserimento');
        if (campoDataInserimento) {
            campoDataInserimento.value = dataOdierna;
        }
        // nuovoMovDataFlusso = valore dalla td.dataScadenza della riga del bottone (formato in pagina: g/m/a → YYYY-MM-DD)
        var row = btn && btn.closest ? btn.closest('tr') : null;
        var tdScadenza = row ? row.querySelector('td.dataScadenza') : null;
        var campoDataFlusso = modalEl.querySelector('#nuovoMovDataFlusso') || document.getElementById('nuovoMovDataFlusso');
        if (campoDataFlusso && tdScadenza) {
            var testo = (tdScadenza.textContent || tdScadenza.innerText || '').trim();
            if (testo) {
                var parti = testo.split('/');
                if (parti.length === 3) {
                    var g = ('0' + parti[0].trim()).slice(-2);
                    var m = ('0' + parti[1].trim()).slice(-2);
                    var a = parti[2].trim();
                    campoDataFlusso.value = a + '-' + m + '-' + g;
                }
            }
        }
        // nuovoMovImporto = parte intera dell'importo fattura dalla td.importoRata della riga (data-importo-euro)
        var tdImporto = row ? row.querySelector('td.importoRata') : null;
        var campoImporto = modalEl.querySelector('#nuovoMovImporto') || document.getElementById('nuovoMovImporto');
        var campoImportoCent = modalEl.querySelector('#nuovoMovImportoCent') || document.getElementById('nuovoMovImportoCent');
        if (campoImporto && tdImporto) {
            var importoEuro = tdImporto.getAttribute('data-importo-euro');
            var importoCent = tdImporto.getAttribute('data-importo-cent');
            if (importoEuro !== null && importoEuro !== '') {
                campoImporto.value = importoEuro;
                if (campoImportoCent) {
                    campoImportoCent.value = (importoCent !== null && importoCent !== '') ? importoCent : '00';
                }
            }
        }
        // nuovoMovFattCollegata = id della fattura della riga (dal bottone data-fatt-id)
        var fattId = btn && btn.getAttribute ? btn.getAttribute('data-fatt-id') : null;
        var campoFattCollegata = modalEl.querySelector('#nuovoMovFattCollegata') || document.getElementById('nuovoMovFattCollegata');
        if (campoFattCollegata && fattId) {
            campoFattCollegata.value = fattId;
        }
        // nuovoMovNote = aggiungi id e nome del contratto nelle note
        var contrId = btn && btn.getAttribute ? btn.getAttribute('data-contr-id') : '';
        var contrNome = btn && btn.getAttribute ? btn.getAttribute('data-contr-nome') : '';
        var campoNote = modalEl.querySelector('#nuovoMovNote') || document.getElementById('nuovoMovNote');
        if (campoNote && (contrId || contrNome)) {
            var testoContratto = 'Contratto: ' + (contrId || '') + ' - ' + (contrNome || '');
            campoNote.value = campoNote.value ? campoNote.value.trim() + '\n' + testoContratto : testoContratto;
        }
        var modal = typeof bootstrap !== 'undefined' && bootstrap.Modal ? new bootstrap.Modal(modalEl) : null;
        if (modal) {
            modal.show();
        }
    }
}
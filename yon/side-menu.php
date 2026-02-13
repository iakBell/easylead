<div id="sideMenu" class="flex-shrink-0 p-3 text-white bg-blu h-100 stretto fixed-top">
    <div class="w-100 border-bottom py-2 mb-2">
      <img src="<?php echo home_url(); ?>/wp-content/uploads/logo-w-t60.png" class="p-2 align-items-center justify-content-center" width="40">
    </div>
    <div class="w-100 border-bottom py-2 mb-2">
        <button type="button" onclick="innescaSideMenu('largo')" class="btn-allarga btn-alink-w p-2 align-items-center justify-content-center w-100"><i class="ph-bold ph-arrow-fat-line-right"></i></button>
        <button type="button" onclick="innescaSideMenu('stretto')" class="btn-stringi btn-alink-w p-2 align-items-center justify-content-end w-100"><i class="ph-bold ph-arrow-fat-line-left"></i></button>
    </div>
    <?php if ( is_user_logged_in() ) {
        global $current_user;
        $my_user = $current_user->user_login;
        $my_user_email = $current_user->email;
        $my_user_id = $current_user->ID;
        $ruolo = $current_user->roles[0];
        if ($ruolo=="gestore" || $ruolo=="amministrazione" || $ruolo=="administrator" ) {
    ?>
    <ul class="list-unstyled ps-0 text-white">
      <li class="mb-2 border-bottom pb-2">
          <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="true">
              <i class="ph-fill ph-gauge"></i>
          </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 btn-etichetta" data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="true">
          Dashboard
        </button>
        <div class="collapse" id="dashboard-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/dashboard" class="d-inline-flex btn-alink-w py-2">Generale</a></li>
          </ul>
        </div>
      </li>
    <li class="mb-2 border-bottom pb-2">
          <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#amministrazione-collapse" aria-expanded="true">
              <i class="ph-fill ph-house"></i>
          </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 btn-etichetta" data-bs-toggle="collapse" data-bs-target="#amministrazione-collapse" aria-expanded="true">
          Amministrazione
        </button>
        <div class="collapse" id="amministrazione-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/elenco-contratti" class="d-inline-flex btn-alink-w py-2">Vendite</a></li>
            <li><a href="<?php echo home_url(); ?>/elenco-fatture" class="d-inline-flex btn-alink-w py-2">Fatture</a></li>
          </ul>
        </div>
      </li>
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="true">
          <i class="ph-bold ph-folder-user"></i>
        </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
          CRM
        </button>
        <div class="collapse" id="crm-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/elenco-leads" class="d-inline-flex btn-alink-w py-2">Funnel</a></li>
            <li><a href="<?php echo home_url(); ?>/elenco-clienti" class="d-inline-flex btn-alink-w py-2">Contatti</a></li>
            <li><a href="<?php echo home_url(); ?>/elenco-clienti-vendite" class="d-inline-flex btn-alink-w py-2">Clienti</a></li>
              <li><a href="<?php echo home_url(); ?>/elenco-preventivi" class="d-inline-flex btn-alink-w py-2">Preventivi</a></li>
              </ul>
          </div>
      </li>
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#anagrafiche-collapse" aria-expanded="true">
            <i class="ph-bold ph-identification-card"></i>
        </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#anagrafiche-collapse" aria-expanded="false">
            Anagrafiche
        </button>
        <div class="collapse" id="anagrafiche-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-emittenti" class="d-inline-flex btn-alink-w py-2">Azienda</a></li>
                <!-- <li><a href="#" class="d-inline-flex btn-alink-w py-2">Casse</a></li> -->
                <li><a href="<?php echo home_url(); ?>/elenco-fornitori" class="d-inline-flex btn-alink-w py-2">Fornitori</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-listini" class="d-inline-flex btn-alink-w py-2">Listini</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-prodotti" class="d-inline-flex btn-alink-w py-2">Prodotti</a></li>
            </ul>
        </div>
    </li>
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="true">
            <i class="ph-bold ph-user"></i>
        </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="false">
            HR
        </button>
        <div class="collapse" id="hr-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-risorse" class="d-inline-flex btn-alink-w py-2">Risorse</a></li>
            </ul>
        </div>
    </li>
    <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#settings-collapse" aria-expanded="true">
            <i class="ph-bold ph-gear"></i>
        </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#settings-collapse" aria-expanded="false">
            Settings
        </button>
        <div class="collapse" id="settings-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="#" class="d-inline-flex btn-alink-w py-2">Template</a></li>
          </ul>
        </div>
      </li>
    </ul>
    <?php } else {
      if ($ruolo=="agente" || $ruolo=="storemanager" ) { ?>
      <ul class="list-unstyled ps-0 text-white">
        <li class="mb-2 border-bottom pb-2">
          <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="true">
            <i class="ph-bold ph-folder-user"></i>
          </button>
          <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
            CRM
          </button>
          <div class="collapse" id="crm-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
              
              <li><a href="<?php echo home_url(); ?>/elenco-leads" class="d-inline-flex btn-alink-w py-2">Leads</a></li>
              
              </ul>
            </div>
          </li>
        </ul>
      <?php }
      if ($ruolo=="salesmanager" ) { ?>
        <ul class="list-unstyled ps-0 text-white">
        <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="true">
            <i class="ph-bold ph-user"></i>
        </button>
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="false">
            HR
        </button>
        <div class="collapse" id="hr-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-risorse" class="d-inline-flex btn-alink-w py-2">Risorse</a></li>
            </ul>
        </div>
    </li>
          <li class="mb-2 border-bottom pb-2">
            <button class="btn-alink-w py-2 d-inline-flex align-items-center justify-content-center w-100 font-700 btn-icona" onclick="innescaSideMenu('largo')"  data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="true">
              <i class="ph-bold ph-folder-user"></i>
            </button>
            <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
              CRM
            </button>
            <div class="collapse" id="crm-collapse">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-leads" class="d-inline-flex btn-alink-w py-2">Leads</a></li>
              </ul>
            </div>
          </li>
        </ul>
      <?php }
      }
    }
    ?>
  </div>
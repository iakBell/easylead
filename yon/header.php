<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width" />
<title><?php wp_title( ' | ', true, 'right' ); ?></title>

<!-- bootstrap e comandi x js personalizzati -->
<script src="https://unpkg.com/@phosphor-icons/web"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_uri(); ?>?ver=<?php echo rand(1,10000);?>" />
<!-- <link rel="stylesheet" type="text/css" href="<?php //bloginfo('template_url');?>/css/glassmorphism.css?ver=<?php //echo rand(1,10000);?>" /> -->
<link href="<?php bloginfo('template_url');?>/lightbox/lightbox.css" rel="stylesheet">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
<script>
// Variabili globali per gli URL base del sito e del tema
var siteBaseUrl = '<?php echo home_url(); ?>';
var themeBaseUrl = '<?php echo get_template_directory_uri(); ?>';
</script>
<script src="<?php bloginfo('template_url');?>/js/comandi.js"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,400;0,700;0,800;0,900;1,200;1,400;1,700;1,800;1,900&display=swap" rel="stylesheet">

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<!-- questo software è stato analizzato e realizato da Iacopo Bellavia per la Easy Digital Group Srl di Fiumicino (RM) -->
<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    $permessoCollaboratore=0;
    $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'meta_query' => array(array('key'=>'risorsaUser','value' => isset($my_user_id) ? $my_user_id : 0))) );
    if ( $the_queryRisorse->have_posts() ) {
        while ( $the_queryRisorse->have_posts() ) {
            $the_queryRisorse->the_post();
            $risorsaID = get_the_ID();
            $elencoCollaboratori [get_the_ID()]= get_the_title();
            $risorsaUser = get_post_meta(isset($post) ? $post->ID : 0, 'risorsaUser', true);
            if ($risorsaUser==(isset($my_user_id) ? $my_user_id : 0)) {
                $permessoCollaboratore=$risorsaID;
            }
        }
    }
    if (isset($permessoCollaboratore) && $permessoCollaboratore!=0) {
      $elencoFormazPermesse=[];
      $the_queryFormazione = new WP_Query( array( 'post_type' => 'formazione', 'page_id' => isset($frm) ? $frm : 0) );
      if ( $the_queryFormazione->have_posts() ) {
        while ( $the_queryFormazione->have_posts() ) {
          $the_queryFormazione->the_post();
          $formazId = get_the_ID();
          $formazTit = get_the_title();
          $formazIdCli = get_post_meta(isset($post) ? $post->ID : 0, 'formazIdCli', true);
          $formazElencoCollaboratori = get_post_meta(isset($post) ? $post->ID : 0, 'formazElencoCollaboratori', true);
          $formazElencoCollaboratoriArray = explode(",", $formazElencoCollaboratori);
          if (in_array(isset($permessoCollaboratore) ? $permessoCollaboratore : 0,$formazElencoCollaboratoriArray)) {
            $elencoFormazPermesse [get_the_ID()]= get_the_title();
          }
        }
      }
    }
    // if ($elencoFormazPermesse) {
    //   echo var_dump($elencoFormazPermesse);
    // }
} ?>
<!-- <div id="sideMenuWrap" class="vh-100 position-absolute start-0 top-0 noPrint" style="margin-top:80px">
    <?php //include 'side-menu.php';?>
</div> -->
	<nav class="wrap bg-white py-3 border-bottom noPrint sticky-top">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="d-flex justify-content-between align-items-center">
						<button class="btn-tondo-b" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"><i class="ph-bold ph-list"></i></button>
						<a class="btn btn-alink" href="<?php echo home_url(); ?>/"><img src="<?php echo home_url(); ?>/wp-content/uploads/logo-easy-lead.png" width="160" class="ms-4 d-none d-md-block"><img src="<?php echo home_url(); ?>/wp-content/uploads/easylead-logo.png" width="40" class="d-block d-md-none"></a>
						<p class="text-center mb-0 me-4 font-14 ms-auto"><?php echo isset($my_user) ? $my_user : '';?></p>
						<?php if (is_user_logged_in()) { ?>
							<!-- <a href="<?php //echo wp_logout_url( get_permalink() ); ?>" class="font-16 me-0 me-md-5 text-grigioC" style="text-decoration:none">Esci<i class="ms-2 ph ph-sign-out font-20"></i></a></p> -->
							<a href="<?php echo wp_logout_url( get_permalink() ); ?>" class="btn-tondo-b"><i class="ph ph-sign-out"></i></a>
						<?php } else { ?>
							<!-- <a href="<?php //echo wp_login_url( get_permalink() ); ?>" class="font-16 me-0 me-md-5 text-grigioC" style="text-decoration:none">Accedi<i class="ms-2 ph ph-sign-in font-20"></i></a></p> -->
							<a href="<?php echo wp_login_url( get_permalink() ); ?>" class="btn-tondo-b"><i class="ph ph-sign-in"></i></a>
              <?php }	?>
							<a href="<?php echo home_url(); ?>/guida" class="btn-tondo-b ms-3"><i class="ph ph-question-mark"></i></a></p>
					</div>
				</div>
			</div>
		</div>
	</nav>
	
<div class="offcanvas offcanvas-start bg-black-75" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
	<div class="offcanvas-header">
		<!-- <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">Backdrop with scrolling</h5> -->
		<button type="button" class="btn-tondo-w ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"><i class="ph ph-x"></i></button>
	</div>
	<div class="offcanvas-body">
	<?php if ( is_user_logged_in() ) {
        global $current_user;
        $my_user = $current_user->user_login;
        $my_user_email = $current_user->email;
        $my_user_id = $current_user->ID;
        $ruolo = $current_user->roles[0];
        if (isset($ruolo) && ($ruolo=="gestore" || $ruolo=="amministrazione" || $ruolo=="administrator" )) {
    ?>
    <ul class="list-unstyled ps-0 text-white">
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 btn-etichetta" data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="true">
		<i class="ph-fill ph-gauge me-2 font-24"></i>Dashboard
        </button>
        <div class="collapse" id="dashboard-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/dashboard" class="d-inline-flex btn-alink-w py-2">Generale</a></li>
          </ul>
        </div>
      </li>
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 btn-etichetta" data-bs-toggle="collapse" data-bs-target="#drive-collapse" aria-expanded="true">
		<i class="ph-fill ph-folder-open me-2 font-24"></i>Drive
        </button>
        <div class="collapse" id="drive-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/elenco-file" class="d-inline-flex btn-alink-w py-2">File</a></li>
          </ul>
        </div>
      </li>
    <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 btn-etichetta" data-bs-toggle="collapse" data-bs-target="#amministrazione-collapse" aria-expanded="true">
		<i class="ph-fill ph-house me-2 font-24"></i>Amministrazione
        </button>
        <div class="collapse" id="amministrazione-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="<?php echo home_url(); ?>/elenco-contratti" class="d-inline-flex btn-alink-w py-2">Vendite</a></li>
            <li><a href="<?php echo home_url(); ?>/elenco-fatture" class="d-inline-flex btn-alink-w py-2">Fatture</a></li>
            <li><a href="<?php echo home_url(); ?>/elenco-movimenti" class="d-inline-flex btn-alink-w py-2">Movimenti</a></li>
          </ul>
        </div>
      </li>
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
		<i class="ph-bold ph-folder-user me-2 font-24"></i>CRM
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
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#anagrafiche-collapse" aria-expanded="false">
		<i class="ph-bold ph-identification-card me-2 font-24"></i>Anagrafiche
        </button>
        <div class="collapse" id="anagrafiche-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-emittenti" class="d-inline-flex btn-alink-w py-2">Azienda</a></li>
                <!-- <li><a href="#" class="d-inline-flex btn-alink-w py-2">Casse</a></li> -->
                <li><a href="<?php echo home_url(); ?>/elenco-negozi" class="d-inline-flex btn-alink-w py-2">Negozi</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-fornitori" class="d-inline-flex btn-alink-w py-2">Fornitori</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-listini" class="d-inline-flex btn-alink-w py-2">Listini</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-categorie" class="d-inline-flex btn-alink-w py-2">Categorie</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-tipologie" class="d-inline-flex btn-alink-w py-2">Tipologie</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-prodotti" class="d-inline-flex btn-alink-w py-2">Prodotti</a></li>
                <li><a href="<?php echo home_url(); ?>/elenco-iva" class="d-inline-flex btn-alink-w py-2">IVA</a></li>
            </ul>
        </div>
    </li>
    
    <li class="mb-2 border-bottom pb-2">
		  <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="false">
            <i class="ph-bold ph-user me-2 font-24"></i>HR
        </button>
        <div class="collapse" id="hr-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-risorse" class="d-inline-flex btn-alink-w py-2">Risorse</a></li>
            </ul>
        </div>
    </li>
    <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#settings-collapse" aria-expanded="false">
			<i class="ph-bold ph-gear me-2 font-24"></i>Settings
        </button>
        <div class="collapse" id="settings-collapse">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
            <li><a href="#" class="d-inline-flex btn-alink-w py-2">Template</a></li>
            <?php 
            if (isset($ruolo) && $ruolo=="amministrazione") {
              echo "<li><a href='" . home_url() . "/elenco-utenti' class='d-inline-flex btn-alink-w py-2'>Utenti</a></li>";
              echo "<li><a href='" . home_url() . "/elenco-gruppi' class='d-inline-flex btn-alink-w py-2'>Gruppi</a></li>";
            }
            ?>
          </ul>
        </div>
      </li>
    </ul>
    <?php } else {
    if (isset($ruolo) && ($ruolo=="agente" || $ruolo=="storemanager") ) { ?>
      	<ul class="list-unstyled ps-0 text-white">
			<li class="mb-2 border-bottom pb-2">
				<button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
					<i class="ph-bold ph-folder-user me-2 font-24"></i>CRM
				</button>
				<div class="collapse" id="crm-collapse">
					<ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
						<li><a href="<?php echo home_url(); ?>/elenco-leads" class="d-inline-flex btn-alink-w py-2">Leads</a></li>
            <?php
            $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'meta_query' => array(array('key'=>'risorsaUser','value'=>isset($my_user_id) ? $my_user_id : 0)) ) );
            if ( $the_queryRisorse->have_posts() ) {
              while ( $the_queryRisorse->have_posts() ) {
                  $the_queryRisorse->the_post();
                  $risorsaId = get_the_ID();
              }
            }
            ?>
						<li><a href="<?php echo home_url(); ?>/risorsa/?rsr=<?php echo isset($risorsaId) ? $risorsaId : '';?>" class="d-inline-flex btn-alink-w py-2">Pagina personale</a></li>
					</ul>
				</div>
			</li>
		</ul>
	<?php }
      if (isset($ruolo) && $ruolo=="salesmanager" ) { ?>
        <ul class="list-unstyled ps-0 text-white">
			<li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="false">
			    <i class="ph-bold ph-user me-2 font-24"></i>HR
        </button>
        <div class="collapse" id="hr-collapse">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-risorse" class="d-inline-flex btn-alink-w py-2">Risorse</a></li>
            </ul>
        </div>
    </li>
          <li class="mb-2 border-bottom pb-2">
            <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#crm-collapse" aria-expanded="false">            
            <i class="ph-bold ph-folder-user me-2 font-24"></i> CRM
            </button>
            <div class="collapse" id="crm-collapse">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-leads" class="d-inline-flex btn-alink-w py-2">Leads</a></li>
              </ul>
            </div>
          </li>
          <li class="mb-2 border-bottom pb-2">
            <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#anagrafiche-collapse-sm" aria-expanded="false">
              <i class="ph-bold ph-identification-card me-2 font-24"></i>Anagrafiche
            </button>
            <div class="collapse" id="anagrafiche-collapse-sm">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="<?php echo home_url(); ?>/elenco-negozi" class="d-inline-flex btn-alink-w py-2">Negozi</a></li>
              </ul>
            </div>
          </li>
        </ul>
      <?php }
      if (isset($ruolo) && $ruolo=="agentehr" ) { ?>
        <ul class="list-unstyled ps-0 text-white">
          <li class="mb-2 border-bottom pb-2">
            <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#settings-collapse" aria-expanded="false">
      		  	<i class="ph-bold ph-gear me-2 font-24"></i>Settings
            </button>
            <div class="collapse" id="settings-collapse">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <li><a href="#" class="d-inline-flex btn-alink-w py-2">Template</a></li>
                <li><a href='<?php echo home_url(); ?>/elenco-utenti' class='d-inline-flex btn-alink-w py-2'>Utenti</a></li>
                <li><a href='<?php echo home_url(); ?>/elenco-gruppi' class='d-inline-flex btn-alink-w py-2'>Gruppi</a></li>
              </ul>
            </div>
          </li>
        <li class="mb-2 border-bottom pb-2">
          <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#hr-collapse" aria-expanded="false">
            <i class="ph-bold ph-user me-2 font-24"></i>HR
          </button>
          <div class="collapse" id="hr-collapse">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                  <li><a href="<?php echo home_url(); ?>/elenco-risorse" class="d-inline-flex btn-alink-w py-2">Risorse</a></li>
              </ul>
          </div>
      </li>
        </ul>
      <?php }
      }
    }
    ?>
    <ul class="list-unstyled ps-0 text-white">
      <li class="mb-2 border-bottom pb-2">
        <button class="btn-alink-w py-2 d-inline-flex align-items-center w-100 font-700 collapsed btn-etichetta" data-bs-toggle="collapse" data-bs-target="#formazione-collapse" aria-expanded="false">
              <i class="ph-bold ph-user me-2 font-24"></i>Formazione
          </button>
          <div class="collapse" id="formazione-collapse">
              <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-2">
                <?php if (isset($elencoFormazPermesse) && $elencoFormazPermesse) { 
                  // echo var_dump($elencoFormazPermesse);
                  foreach ($elencoFormazPermesse as $formazId => $formazTit) { 
                    ?>
                    <li><a href="<?php echo home_url(); ?>/vedi-formazione?frm=<?php echo $formazId;?>" class="d-inline-flex btn-alink-w py-2"><?php echo $formazTit;?></a></li>
                <?php } 
                  }
                  if (isset($ruolo) && ($ruolo=="gestore" || $ruolo=="amministrazione" || $ruolo=="administrator" )) { ?>
                  <li><a href="<?php echo home_url(); ?>/elenco-formazione" class="d-inline-flex btn-alink-w py-2">Elenco formazione</a></li>
                  <li><a href="<?php echo home_url(); ?>/elenco-corsisti" class="d-inline-flex btn-alink-w py-2">Corsisti</a></li>
                  <?php }
                  ?>

              </ul>
          </div>
      </li>
    </ul>
	</div>
</div>
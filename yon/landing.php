<?php
/*Template name: landing*/
?>
<?php get_header('landing'); ?>


<?php 

if ( have_posts() ) : while ( have_posts() ) : the_post(); 
	$campagnaLandingID = get_post_meta($post->ID, 'campagnaLandingID', true);
    $campagnaLanding = get_post_meta($post->ID, 'campagnaLanding', true);
	$resellerLanding = get_post_meta($post->ID, 'resellerLanding', true);
    $emailCliCreazioneLeadLanding = get_post_meta($post->ID, 'emailCliCreazioneLeadLanding', true);
    $agenteLanding = get_post_meta($post->ID, 'agenteLanding', true);
    $tipoLeadLanding = get_post_meta($post->ID, 'tipoLeadLanding', true);
    $nomeClienteLanding = get_post_meta($post->ID, 'nomeClienteLanding', true);
    $cognomeClienteLanding = get_post_meta($post->ID, 'cognomeClienteLanding', true);
    $tipoLeadObblLanding = get_post_meta($post->ID, 'tipoLeadObblLanding', true);
    $nomeClienteObblLanding = get_post_meta($post->ID, 'nomeClienteObblLanding', true);
    $cognomeClienteObblLanding = get_post_meta($post->ID, 'cognomeClienteObblLanding', true);
    $telClienteLanding = get_post_meta($post->ID, 'telClienteLanding', true);
    $emailClienteLanding = get_post_meta($post->ID, 'emailClienteLanding', true);
    $telClienteObblLanding = get_post_meta($post->ID, 'telClienteObblLanding', true);
    $emailClienteObblLanding = get_post_meta($post->ID, 'emailClienteObblLanding', true);

    $indirizzoClienteLanding = get_post_meta($post->ID, 'indirizzoClienteLanding', true);
    $cittaClienteLanding = get_post_meta($post->ID, 'cittaClienteLanding', true);
    $provClienteLanding = get_post_meta($post->ID, 'provClienteLanding', true);
    $capClienteLanding = get_post_meta($post->ID, 'capClienteLanding', true);
    $cfClienteLanding = get_post_meta($post->ID, 'cfClienteLanding', true);
    $ivaAziendaClienteLanding = get_post_meta($post->ID, 'ivaAziendaClienteLanding', true);
    $nomeAziendaClienteLanding = get_post_meta($post->ID, 'nomeAziendaClienteLanding', true);
    $settoreAziendaClienteLanding = get_post_meta($post->ID, 'settoreAziendaClienteLanding', true);
    $indirizzoAziendaClienteLanding = get_post_meta($post->ID, 'indirizzoAziendaClienteLanding', true);
    $cittaAziendaClienteLanding = get_post_meta($post->ID, 'cittaAziendaClienteLanding', true);
    $provAziendaClienteLanding = get_post_meta($post->ID, 'provAziendaClienteLanding', true);
    $capAziendaClienteLanding = get_post_meta($post->ID, 'capAziendaClienteLanding', true);
    $noteLeadLanding = get_post_meta($post->ID, 'noteLeadLanding', true);
    
	$indirizzoClienteObblLanding = get_post_meta($post->ID, 'indirizzoClienteObblLanding', true);
    $cittaClienteObblLanding = get_post_meta($post->ID, 'cittaClienteObblLanding', true);
    $provClienteObblLanding = get_post_meta($post->ID, 'provClienteObblLanding', true);
    $capClienteObblLanding = get_post_meta($post->ID, 'capClienteObblLanding', true);
    $cfClienteObblLanding = get_post_meta($post->ID, 'cfClienteObblLanding', true);
    $ivaAziendaClienteObblLanding = get_post_meta($post->ID, 'ivaAziendaClienteObblLanding', true);
    $nomeAziendaClienteObblLanding = get_post_meta($post->ID, 'nomeAziendaClienteObblLanding', true);
    $settoreAziendaClienteObblLanding = get_post_meta($post->ID, 'settoreAziendaClienteObblLanding', true);
    $indirizzoAziendaClienteObblLanding = get_post_meta($post->ID, 'indirizzoAziendaClienteObblLanding', true);
    $cittaAziendaClienteObblLanding = get_post_meta($post->ID, 'cittaAziendaClienteObblLanding', true);
    $provAziendaClienteObblLanding = get_post_meta($post->ID, 'provAziendaClienteObblLanding', true);
    $capAziendaClienteObblLanding = get_post_meta($post->ID, 'capAziendaClienteObblLanding', true);
    $noteLeadObblLanding = get_post_meta($post->ID, 'noteLeadObblLanding', true);
	// echo "cognome: ".$cognomeClienteLanding;
	if (!$agenteLanding || $agenteLanding=="") {
		$agenteLanding = $_GET["ag"];
	}
?>

<?php
// echo $campagnaLandingID;
if ($campagnaLandingID && $campagnaLandingID !="") {
	the_content();
	// echo $campagnaLandingID;
	$doveSiamo = get_post_field( 'post_name', get_the_ID() );
	// echo $doveSiamo;
	if ($tipoLeadObblLanding =="s") {
		$tipoLeadObblLanding = "required =''";
		$tipoLeadObblLandingTxt = "(richiesto)";
	} 
	if ($nomeClienteObblLanding =="s") {
		$nomeClienteObblLanding = "required=''";
		$nomeClienteObblLandingTxt = "(richiesto)";
	}
	if ($cognomeClienteObblLanding =="s") {
		$cognomeClienteObblLanding = "required=''";
		$cognomeClienteObblLandingTxt = "(richiesto)";
	}
	if ($telClienteObblLanding =="s") {
		$telClienteObblLanding = "required=''";
		$telClienteObblLandingTxt = "(richiesto)";
	}
	if ($emailClienteObblLanding =="s") {
		$emailClienteObblLanding = "required=''";
		$emailClienteObblLandingTxt = "(richiesto)";
	}
	if ($indirizzoClienteObblLanding =="s") {
		$indirizzoClienteObblLanding = "required=''";
		$indirizzoClienteObblLandingTxt = "(richiesto)";
	}
	if ($cittaClienteObblLanding =="s") {
		$cittaClienteObblLanding = "required=''";
		$cittaClienteObblLandingTxt = "(richiesto)";
	}
	if ($provClienteObblLanding =="s") {
		$provClienteObblLanding = "required=''";
		$provClienteObblLandingTxt = "(richiesto)";
	}
	if ($capClienteObblLanding =="s") {
		$capClienteObblLanding = "required=''";
		$capClienteObblLandingTxt = "(richiesto)";
	}
	if ($ivaAziendaClienteObblLanding =="s") {
		$ivaAziendaClienteObblLanding = "required=''";
		$ivaAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($nomeAziendaClienteObblLanding =="s") {
		$nomeAziendaClienteObblLanding = "required=''";
		$nomeAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($settoreAziendaClienteObblLanding =="s") {
		$settoreAziendaClienteObblLanding = "required=''";
		$settoreAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($indirizzoAziendaClienteObblLanding =="s") {
		$indirizzoAziendaClienteObblLanding = "required=''";
		$indirizzoAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($cittaAziendaClienteObblLanding =="s") {
		$cittaAziendaClienteObblLanding = "required=''";
		$cittaAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($provAziendaClienteObblLanding =="s") {
		$provAziendaClienteObblLanding = "required=''";
		$provAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($capAziendaClienteObblLanding =="s") {
		$capAziendaClienteObblLanding = "required=''";
		$capAziendaClienteObblLandingTxt = "(richiesto)";
	}
	if ($noteLeadObblLanding =="s") {
		$noteLeadObblLanding = "required=''";
		$noteLeadObblLandingTxt = "(richiesto)";
	}
	?>


<div id="modulo" class="wrap bg-white">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<form method="POST" action="<?php echo home_url(); ?>/crea-lead-da-landing?org=<?php echo $doveSiamo;?>" enctype="multipart/form-data">
					<div id="datiLead" class="row">
						<?php //echo "Email? ".$emailCliCreazioneLeadLanding;?>
						<!-- DATI INVISIBILI -->
						<div class="d-none">
							<input type="text" id="campagnaLandingID" name="campagnaLandingID" class="form-control" value="<?php echo $campagnaLandingID;?>">
							<input type="text" id="campagnaLanding" name="campagnaLanding" class="form-control" value="<?php echo $campagnaLanding;?>">
							<input type="text" id="resellerLanding" name="resellerLanding" class="form-control" value="<?php echo $resellerLanding;?>">
							<input type="text" id="agenteLanding" name="agenteLanding" class="form-control" value="<?php echo $agenteLanding;?>">
							<input type="text" id="emailCliCreazioneLeadLanding" name="emailCliCreazioneLeadLanding" class="form-control" value="<?php echo $emailCliCreazioneLeadLanding;?>">
						</div>
						<p class="text-black h5 mb-4">Inserisci i tuoi dati, ti richiamiamo noi</p>
						<?php if ($tipoLeadLanding && $tipoLeadLanding !="" && $tipoLeadLanding !="n") { ?>
							<div class="form-group mb-3 col-12">
								<div class="row">
									<div class="col-12 col-md-3">
										<label for="nuovoLeadTipoCliente" class="form-label">Tipologia contatto <?php echo $tipoLeadObblLandingTxt;?></label>
									</div>
									<div class="col-12 col-md-9">
										<select class="form-select campo" name="nuovoLeadTipoCliente" id="nuovoLeadTipoCliente" <?php echo $tipoLeadObblLanding;?>>
											<option value="" selected>Scegli...</option>
											<option value="privato">Privato</option>
											<option value="business">Business</option>
										</select>
									</div>
								</div>
							</div>
						<?php } ?>
						<?php if ($nomeClienteLanding && $nomeClienteLanding !="" && $nomeClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadNome" class="form-label">Nome <?php echo $nomeClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadNome" name="nuovoLeadNome" class="form-control campo" value="" <?php echo $nomeClienteObblLanding;?>>
							</div>
						<?php } ?>
						
						<?php if ($cognomeClienteLanding && $cognomeClienteLanding !="" && $cognomeClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadCognome" class="form-label">Cognome <?php echo $cognomeClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadCognome" name="nuovoLeadCognome" class="form-control campo" value="" <?php echo $cognomeClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($telClienteLanding && $telClienteLanding !="" && $telClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadTel" class="form-label">Telefono <?php echo $telClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadTel" name="nuovoLeadTel" class="form-control campo" value="" <?php echo $telClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($emailClienteLanding && $emailClienteLanding !="" && $emailClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadEmail" class="form-label">Email <?php echo $emailClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadEmail" name="nuovoLeadEmail" class="form-control campo" value="" <?php echo $emailClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($indirizzoClienteLanding && $indirizzoClienteLanding !="" && $indirizzoClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadIndirizzo" class="form-label">Indirizzo <?php echo $indirizzoClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadIndirizzo" name="nuovoLeadIndirizzo" class="form-control campo" value="" <?php echo $indirizzoClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($cittaClienteLanding && $cittaClienteLanding !="" && $cittaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6 col-12 col-md-6">
								<label for="nuovoLeadCitta" class="form-label">Città <?php echo $cittaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadCitta" name="nuovoLeadCitta" class="form-control campo" value="" <?php echo $cittaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($provClienteLanding && $provClienteLanding !="" && $provClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadProv" class="form-label">Provincia <?php echo $provClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadProv" name="nuovoLeadProv" class="form-control campo" value="" <?php echo $provClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($capClienteLanding && $capClienteLanding !="" && $capClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadCap" class="form-label">CAP <?php echo $capClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadCap" name="nuovoLeadCap" class="form-control campo" value="" <?php echo $capClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($cfClienteLanding && $cfClienteLanding !="" && $cfClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadCf" class="form-label">CF <?php echo $cfClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadCf" name="nuovoLeadCf" class="form-control campo" value="" <?php echo $cfClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($nomeAziendaClienteLanding && $nomeAziendaClienteLanding !="" && $nomeAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAzienda" class="form-label">Nome Azienda <?php echo $nomeAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAzienda" name="nuovoLeadAzienda" class="form-control campo" value="" <?php echo $nomeAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($settoreAziendaClienteLanding && $settoreAziendaClienteLanding !="" && $settoreAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAziendaSettore" class="form-label">Settore commerciale <?php echo $settoreAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAziendaSettore" name="nuovoLeadAziendaSettore" class="form-control campo" value="" <?php echo $settoreAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($ivaAziendaClienteLanding && $ivaAziendaClienteLanding !="" && $ivaAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadIva" class="form-label">IVA <?php echo $ivaAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadIva" name="nuovoLeadIva" class="form-control campo" value="" <?php echo $ivaAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($indirizzoAziendaClienteLanding && $indirizzoAziendaClienteLanding !="" && $indirizzoAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAziendaIndirizzo" class="form-label">Indirizzo Azienda <?php echo $indirizzoAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAziendaIndirizzo" name="nuovoLeadAziendaIndirizzo" class="form-control campo" value="" <?php echo $indirizzoAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($cittaAziendaClienteLanding && $cittaAziendaClienteLanding !="" && $cittaAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAziendaCitta" class="form-label">Città Azienda <?php echo $cittaAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAziendaCitta" name="nuovoLeadAziendaCitta" class="form-control campo" value="" <?php echo $cittaAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($provAziendaClienteLanding && $provAziendaClienteLanding !="" && $provAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAziendaProv" class="form-label">Provincia Azienda <?php echo $provAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAziendaProv" name="nuovoLeadAziendaProv" class="form-control campo" value="" <?php echo $provAziendaClienteObblLanding;?>>
							</div>
						<?php } ?>
						<?php if ($capAziendaClienteLanding && $capAziendaClienteLanding !="" && $capAziendaClienteLanding !="n") { ?>
							<div class="form-group mb-3 col-12 col-md-6">
								<label for="nuovoLeadAziendaCap" class="form-label">CAP Azienda <?php echo $capAziendaClienteObblLandingTxt;?></label>
								<input type="text" id="nuovoLeadAziendaCap" name="nuovoLeadAziendaCap" class="form-control campo" value="" <?php echo $capAziendaClienteObblLanding;?>>
							</div>                        
						<?php } ?>
						<?php if ($noteLeadLanding && $noteLeadLanding !="" && $noteLeadLanding !="n") { ?>
							<div class="form-group mb-3 col-12">
								<label for="nuovoLeadNote" class="form-label">Note <?php echo $noteLeadObblLandingTxt;?></label>
								<textarea type="text" id="nuovoLeadNote" name="nuovoLeadNote" class="form-control campo" <?php echo $noteLeadObblLanding;?>></textarea>
							</div>
						<?php } ?>
					
					</div>
					<p class="text-center py-4">
						<button id="bt-ok" type="submit" class="btn btn-arancione-tondo">Richiedi informazioni</button>
						<!-- <button id="bt-no" type="button" class="btn btn-grigio-tondo">Richiedi informazioni</button> -->
					</p>
					
				</form>
			</div>
		</div>
	</div>
</div>

<?php } ?>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
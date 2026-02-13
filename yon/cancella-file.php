<?php
/*Template name: cancella file*/
?>
<?php get_header("vuoto");

// Verifica nonce per sicurezza (se la richiesta è POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['cancella_file_nonce']) || !wp_verify_nonce($_POST['cancella_file_nonce'], 'cancella_file_action')) {
        wp_die('Errore di sicurezza. Operazione non autorizzata.');
    }
}

$attachment_id = isset($_GET['IDfile']) ? intval($_GET['IDfile']) : 0;
$rdc = isset($_GET['rdc']) ? sanitize_text_field($_GET['rdc']) : '';
$pTp = isset($_GET['pTp']) ? sanitize_text_field($_GET['pTp']) : '';
$pID = isset($_GET['pID']) ? intval($_GET['pID']) : 0;
?>


<div class="wrap-content pb-4" style="margin-left:4.5rem;">
	<div class="container">
		<div class="row">
			<div class="col-12 my-5">
				<h1 class="text-center">Cancella file <?php echo $attachment_id;?></h1>
					
				<?php 
					// Controlla se l'ID dell'attachment è valido
					if ( ! $attachment_id ) {
						return false;
					}

					// Ottieni l'oggetto attachment
					$attachment = get_post($attachment_id);

					// Controlla se l'attachment esiste
					if ( ! $attachment ) {
						return false;
					}

					// Elimina l'attachment
					wp_delete_attachment($attachment_id, true);
					echo "<div class='text-center py-4'>";?>
					<div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
								<?php if ($pTp == "nn") { ?>
									location.href = "<?php echo home_url(); ?>/<?php echo $rdc;?>";
								<?php } else { ?>
									location.href = "<?php echo home_url(); ?>/<?php echo $rdc;?>?<?php echo $pTp;?>=<?php echo $pID;?>";
								<?php } ?>
                            }, 2500);
                        </script>
                    </div>
					<?php
					echo "</div>";
					return true;
				?>
			</div>				
		</div>
	</div>
</div>

<?php get_footer("vuoto");?>
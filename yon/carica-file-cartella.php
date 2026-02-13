<?php
/*Template name: carica file in una cartella*/
?>
<?php get_header("vuoto");

// Verifica nonce per sicurezza
if (!wp_verify_nonce($_POST['carica_file_nonce'], 'carica_file_action')) {
    wp_die('Errore di sicurezza. Operazione non autorizzata.');
}

// Sanitizza e valida input
$cartellaID = isset($_POST['cartellaID']) ? intval($_POST['cartellaID']) : 0;

// Verifica che la cartella esista e appartenga all'utente
if ($cartellaID <= 0 || !get_post($cartellaID) || get_post_type($cartellaID) !== 'folder') {
    wp_die('Cartella non valida.');
}

?>

<a id="inizio_contenuti"></a>
<div id="content-page">
	<div class="wrap-content pb-4">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<h1>Carica nuovo file</h1>
					
					<?php 
					// WordPress environmet
					require( dirname(__FILE__) . '/../../../wp-load.php' );

					// it allows us to use wp_handle_upload() function
					require_once( ABSPATH . 'wp-admin/includes/file.php' );

					// you can add some kind of validation here
					if( empty( $_FILES[ 'profile_picture' ] ) ) {
						// wp_die( 'No files selected.' );
						echo 'Non hai selezionato nessuna immagine';
					}

					$upload = wp_handle_upload( 
						$_FILES[ 'profile_picture' ], 
						array( 'test_form' => false ) 
					);

					if( ! empty( $upload[ 'error' ] ) ) {
						// wp_die( $upload[ 'error' ] );
						echo $upload[ 'error' ] ;
					}

					$parent_post_id = $cartellaID;
					// it is time to add our uploaded image into WordPress media library
					$attachment_id = wp_insert_attachment(
						array(
							'guid'           => $upload[ 'url' ],
							'post_mime_type' => $upload[ 'type' ],
							'post_title'     => basename( $upload[ 'file' ] ),
							'post_content'   => '',
							'post_status'    => 'inherit',
						),
						$upload[ 'file' ],
						$parent_post_id
					);

					if( is_wp_error( $attachment_id ) || ! $attachment_id ) {
						wp_die( 'Upload error.' );
					} else {
						echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
						echo "Il file è stato correttamente caricato";
					}

					// update medatata, regenerate image sizes
					require_once( ABSPATH . 'wp-admin/includes/image.php' );

					wp_update_attachment_metadata(
						$attachment_id,
						wp_generate_attachment_metadata( $attachment_id, $upload[ 'file' ] )
					);
					?>
					<div class="d-flex justify-content-center align-items-center flex-column">
						<i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
						<p class="text-center mt-3">Aggiornamento in corso...</p>
						<script>
							setTimeout(function() {
								location.href = "<?php echo home_url(); ?>/elenco-file";
							}, 2500);
						</script>
					</div>
					<?php	
					// just redirect to the uploaded file
					// wp_safe_redirect( $upload[ 'url' ] );
					
					exit;
					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post(); 
							the_content();
						}
					}
					?>
				
				</div>
			</div>
		</div>
	</div>			
</div>

<?php get_footer("vuoto");?>
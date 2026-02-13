<?php
/*Template name: carica un file*/
?>
<?php get_header("vuoto");
$rdc= $_GET['rdc'];
$pTp= $_GET['pTp'];
$pID=$_GET['pID'];
if ($pTp == "nn") {
	$pID = $_POST['IdContenuto'];
}
?>

<a id="inizio_contenuti"></a>
<div id="content-page">
	<div class="wrap-content pb-4">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<h1>Carica un file</h1>
					
					<?php 
					// echo "nel contenuto: $pID";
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

					$parent_post_id = $pID;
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
								<?php if ($pTp == "nn") { ?>
									location.href = "<?php echo home_url(); ?>/<?php echo $rdc;?>";
								<?php } else { ?>
									location.href = "<?php echo home_url(); ?>/<?php echo $rdc;?>?<?php echo $pTp;?>=<?php echo $pID;?>";
								<?php } ?>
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
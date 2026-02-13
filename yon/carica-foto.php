<?php
/*Template name: carica foto*/

if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Verifica che l'utente abbia i permessi necessari
    if ($ruolo != "gestore" && $ruolo != "amministrazione" && $ruolo != "administrator") {
        ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Carica foto</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari per accedere a questa pagina.</p>
            </div>
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
<?php
        exit;
    }

get_header('vuoto');

$rdc = isset($_GET['rdc']) ? sanitize_text_field($_GET['rdc']) : '';
$pTp = isset($_GET['pTp']) ? sanitize_text_field($_GET['pTp']) : '';
$pID = isset($_GET['pID']) ? intval($_GET['pID']) : 0;
$ele = isset($_GET['ele']) ? sanitize_text_field($_GET['ele']) : '';
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Carica foto</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                       

            <?php // INIZIO CARICAMENTO FOTO
                // Verifica nonce per sicurezza CSRF
                if (!isset($_POST['_wpnonce_carica_foto']) || !wp_verify_nonce($_POST['_wpnonce_carica_foto'], 'carica_foto')) {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza: richiesta non valida</p>";
                } else {
                    // WordPress environmet
                    // echo "Verifico esistenza file... $profile_picture";
                    // if ($profile_picture && $profile_picture!="") {
                        echo "<p class='text-center'>Carico file...</p>";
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
                        set_post_thumbnail( $parent_post_id, $attachment_id );
						echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
						echo "<p class='text-center'>Il file è stato correttamente caricato</p>";
					}
                    
					// update medatata, regenerate image sizes
					require_once( ABSPATH . 'wp-admin/includes/image.php' );
                    
					wp_update_attachment_metadata(
                        $attachment_id,
						wp_generate_attachment_metadata( $attachment_id, $upload[ 'file' ] )
					);
                    
					// just redirect to the uploaded file
					// wp_safe_redirect( $upload[ 'url' ] );
					// exit;
                    // FINE CARICAMENTO FOTO
                // }
                }
                ?>
				<div class="d-flex justify-content-center align-items-center flex-column">
					<i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
					<p class="text-center mt-3">Aggiornamento in corso...</p>
					<script>
						setTimeout(function() {
							location.href = "<?php echo home_url(); ?>/<?php echo $rdc;?>?<?php echo $pTp;?>=<?php echo $pID;?>";
						}, 2500);
					</script>
				</div>
            </div> 
        </div>
    </div>
</div>
<?php } else { 
get_header('vuoto');
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Carica foto</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center">Pagina riservata. Esegui l'accesso per vederla.</p>
            </div>
        </div>
    </div>
</div>
<?php }?>
<?php get_footer('vuoto');?>
<?php
/*Template name: valuta corsista*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; 
    //recupero i dati del modulo
    $valutaCorsistaId = $_POST['valutaCorsistaId'];
    $corsistaVoto = $_POST['corsistaVoto'];
    $formazId = $_POST['formazId'];
    //carico i dati del corsista
    $the_queryCorsista = new WP_Query( array( 'post_type' => 'corsisti', 'p' => $valutaCorsistaId));
    if ( $the_queryCorsista->have_posts() ) {
        while ( $the_queryCorsista->have_posts() ) {
            $the_queryCorsista->the_post();
            $corsistaNome = get_post_meta($post->ID, 'corsistaNome', true);
            $corsistaCognome = get_post_meta($post->ID, 'corsistaCognome', true);
            $corsistaElencoIDCorsi = get_post_meta($post->ID, 'corsistaElencoIDCorsi', true);
            $corsistaElencoVoti = get_post_meta($post->ID, 'corsistaElencoVoti', true);
            $corsistaElencoIDCorsiArray = explode("|",$corsistaElencoIDCorsi);
            $corsistaElencoVotiArray = explode("|",$corsistaElencoVoti);
            $corsistaElencoIDCorsiArrayTot = count($corsistaElencoIDCorsiArray);
        }
    }
    // cerco il numero di item corrispondente al corso e nell'array dei voti sostituisco il voto con il nuovo voto
    for ($i=0;$i<$corsistaElencoIDCorsiArrayTot;$i++) { 
        if ($corsistaElencoIDCorsiArray[$i]==$formazId) {
            $corsistaElencoVotiArray[$i] = $corsistaVoto;
            break;
        }
    }
    $corsistaElencoIDCorsi = implode("|",$corsistaElencoIDCorsiArray);
    $corsistaElencoVoti = implode("|",$corsistaElencoVotiArray);
    ?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Valutazione corsista</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
$post_arr = array(
    'ID'   => $valutaCorsistaId,
    'post_status'  => 'publish',
    'post_type' => 'corsisti',
    'meta_input'   => array(
        'corsistaElencoIDCorsi' => $corsistaElencoIDCorsi,
        'corsistaElencoVoti' => $corsistaElencoVoti,
    )
);

if ($valutaCorsistaId && $valutaCorsistaId !="") {
    $post_id = wp_update_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>Il corsista <span class='text-black font-600'>$corsistaNome $corsistaCognome</span> è stato valutato con $corsistaVoto / 5</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Valutazione non effettuata</p>";
}
if (!is_wp_error($post_id)) {
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
    echo $post_id->get_error_message();
    echo "</p>";
}
?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-formazione?frm=<?php echo $formazId;?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>
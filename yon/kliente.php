<?php
/*Template name: gestisci cliente*/
?>
    <?php get_header('vuoto');
    
    if (!is_user_logged_in()) {
       wp_safe_redirect(wp_login_url());
       exit;
   }
//    if (!isset($_POST['gestisci_cliente_nonce']) || !wp_verify_nonce(wp_unslash($_POST['gestisci_cliente_nonce']), 'gestisci_cliente_action')) {
//        wp_die(esc_html__('Richiesta non valida.', 'yon'));
//    }
   ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra o modifica un cliente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// PER ASSOCIARE IL LEAD
$qualeLead = $_POST['qualeLead']; 

$idComm = $_POST['idComm']; 
$gestione = $_POST['gestione']; 
$kliId = $_POST['kkliId'];
$kliTipo = $_POST['kkliTipo'];
//cliente privato o referente'];
$kliNome = $_POST['kkliNome'];
$kliCognome = $_POST['kkliCognome'];
$titolo = $kliNome." ".$kliCognome;
$kliEmail = $_POST['kkliEmail'];
$kliTelefono = $_POST['kkliTelefono'];
$kliCf = $_POST['kkliCf'];
//dati privato
$kliPrivIndirizzo = $_POST['kkliPrivIndirizzo'];
$kliPrivCitta = $_POST['kkliPrivCitta'];
$kliPrivProv = $_POST['kkliPrivProv'];
$kliPrivCap = $_POST['kkliPrivCap'];
//dati azienda
$kliAziendaNome = $_POST['kkliAziendaNome'];
$kliAziendaPiva = $_POST['kkliAziendaPiva'];
$kliAziendaCF = $_POST['kkliAziendaCF'];
$kliAziendaPEC = $_POST['kkliAziendaPEC'];
$kliAziendaREA = $_POST['kkliAziendaREA'];
$kliAziendaSettore = $_POST['kkliAziendaSettore'];
$kliAziendaIndirizzo = $_POST['kkliAziendaIndirizzo'];
$kliAziendaCitta = $_POST['kkliAziendaCitta'];
$kliAziendaProv = $_POST['kkliAziendaProv'];
$kliAziendaCap = $_POST['kkliAziendaCap'];
$kliAziendaSito = $_POST['kkliAziendaSito'];
$kliAziendaEmail = $_POST['kkliAziendaEmail'];
$kliAziendaTelefono = $_POST['kkliAziendaTelefono'];
$kliCodiceDestinatario = $_POST['kkliCodiceDestinatario'];
$kliPEC = $_POST['kkliPEC'];

if ($kliTipo == "privato") {
    $kliCodiceDestinatario = "0000000";
}

if ($gestione == "nuovo") {
    echo "<p>Creo nuovo cliente...</p>";
    $azione="registrato";
    $post_arr = array(
        'post_title'   => $titolo,
        'post_status'  => 'publish',
        'post_type' => 'klienti',
        'post_author'  => get_current_user_id(),
        'meta_input'   => array(
            'kliTipo' => $kliTipo,
            'kliNome' => $kliNome,
            'kliCognome' => $kliCognome,
            'kliEmail' => $kliEmail,
            'kliTelefono' => $kliTelefono,
            'kliCf' => $kliCf,
            'kliPrivIndirizzo' => $kliPrivIndirizzo,
            'kliPrivCitta' => $kliPrivCitta,
            'kliPrivProv' => $kliPrivProv,
            'kliPrivCap' => $kliPrivCap,
            'kliAziendaNome' => $kliAziendaNome,
            'kliAziendaPiva' => $kliAziendaPiva,
            'kliAziendaCF' => $kliAziendaCF,
            'kliAziendaPEC' => $kliAziendaPEC,
            'kliAziendaREA' => $kliAziendaREA,
            'kliAziendaSettore' => $kliAziendaSettore,
            'kliAziendaIndirizzo' => $kliAziendaIndirizzo,
            'kliAziendaCitta' => $kliAziendaCitta,
            'kliAziendaProv' => $kliAziendaProv,
            'kliAziendaCap' => $kliAziendaCap,
            'kliAziendaSito' => $kliAziendaSito,
            'kliAziendaEmail' => $kliAziendaEmail,
            'kliAziendaTelefono' => $kliAziendaTelefono,
            'kliCodiceDestinatario' => $kliCodiceDestinatario,
            'kliPEC' => $kliPEC,
            'idComm' => $idComm,
        )
    );
} else {
    echo "<p>Modifico cliente...</p>";
    $azione="aggiornato";
    $post_arr = array(
        'ID'   => $kliId,
        'post_title'   => $titolo,
        'post_status'  => 'publish',
        'post_type' => 'klienti',
        'meta_input'   => array(
            'kliTipo' => $kliTipo,
            'kliNome' => $kliNome,
            'kliCognome' => $kliCognome,
            'kliEmail' => $kliEmail,
            'kliTelefono' => $kliTelefono,
            'kliCf' => $kliCf,
            'kliPrivIndirizzo' => $kliPrivIndirizzo,
            'kliPrivCitta' => $kliPrivCitta,
            'kliPrivProv' => $kliPrivProv,
            'kliPrivCap' => $kliPrivCap,
            'kliAziendaNome' => $kliAziendaNome,
            'kliAziendaPiva' => $kliAziendaPiva,
            'kliAziendaCF' => $kliAziendaCF,
            'kliAziendaPEC' => $kliAziendaPEC,
            'kliAziendaREA' => $kliAziendaREA,
            'kliAziendaSettore' => $kliAziendaSettore,
            'kliAziendaIndirizzo' => $kliAziendaIndirizzo,
            'kliCodiceDestinatario' => $kliCodiceDestinatario,
            'kliPEC' => $kliPEC,
            'kliAziendaCitta' => $kliAziendaCitta,
            'kliAziendaProv' => $kliAziendaProv,
            'kliAziendaCap' => $kliAziendaCap,
            'kliAziendaSito' => $kliAziendaSito,
            'kliAziendaEmail' => $kliAziendaEmail,
            'kliAziendaTelefono' => $kliAziendaTelefono,
        )
    );
}
?>

                    <?php
                    // CONTROLLI 
                    $permesso = "n";
                    if ($kliCodiceDestinatario && $kliCodiceDestinatario!="") {
                        $permesso = "s";
                        echo "cod dest ok...<br>";
                    } else {
                        echo "cod dest KO...<br>";
                    }
                    
                    if ($kliPEC && $kliPEC!="") {
                        $permesso = "s";
                        echo "PEC ok...<br>";
                    } else {
                        echo "PEC KO...<br>";
                    }
                    if ($azione=="aggiornato") {
                        $permesso = "s";
                    }
                    echo "tipo kli: $kliTipo";
                    if ($kliTipo == "privato") {
                        if (!$kliCf || $kliCf=="") {
                            $permesso = "n";
                            echo "privato senza CF";
                        }
                    } else {
                        if (!$kliAziendaPiva || $kliAziendaPiva =="") {
                            $permesso = "n";
                            echo "azienda senza PIVA";
                        }
                        if (!$kliAziendaNome || $kliAziendaNome == "") {
                            echo "azienda senza Nome";
                            $permesso = "n";
                        }
                    }

                    if ($permesso=="s") {
                        $post_id = wp_insert_post( $post_arr );
                        echo '<p class="text-center mb-5 h4">Il cliente <span class="text-black font-600">' . esc_html($kliAziendaNome) . '</span> è stato ' . esc_html($azione) . '!</p>';
                        //INIZIA associa cliente a lead
                        $post_arrL = array(
                            'ID'   => $qualeLead,
                            'post_status'  => 'publish',
                            'post_type' => 'leads',
                            'meta_input'   => array(
                                'leadIDKli' => $post_id
                                )
                            );        
                            $post_idL = wp_update_post( $post_arrL );
                            echo "<p class='text-center mb-5 h4'>Il cliente $KliIDxLead è assegnato al lead $qualeLead!</p>";
                            
                            if (!is_wp_error($post_idL)) {
                            } else {
                                echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                                echo $post_idL->get_error_message();
                                echo "</p>";
                            }
                        //FINE associa cliente a lead
                    } else {
                        echo "<p class='text-center text-danger mb-5 h4'>CLIENTE NON REGISTRATO<br>Ricontrolla i campi obbligatori</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-clienti";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
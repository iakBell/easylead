<?php
/*
Template Name: Export csv sessioni
*/
/* PAGINA CORRETTA PER L'EXPORT */
/**
 * Export di dati in formato csv by www.alfonsostriano.it
 *
 * @param  array  $data_array  Un'array di stringhe, array o oggetti
 * @param  string  $filename  Nome del file da esportare (opzionale)
 */
// get_header();

$frmID = $_GET['frmID'];

function export_to_csv( $data_array, $filename = 'default'  ) {
    // Gestione minima degli errori
    if ( !is_array( $data_array ) || empty( $data_array ) )
    return false;
    // Manda l'header corrispondente al formato csv
    header( 'Content-Type: text/csv' );
    header( 'Content-Disposition: attachment;filename=' . $filename  . '.csv');
    // Apre il file in modalit� scrittura
    $fp = fopen( 'php://output', 'w' );
    // Inserisce i dati nel file
    foreach ( $data_array as $data ) {
       // Fa il casting dei dati
       if ( !is_array( $data ) )
           $data = (array) $data;
       // Inserisce i dati nel file, riga x riga, nel formato standard csv
       fputcsv( $fp, $data, ',', '"' );
    }
    // Chiude il file
    fclose( $fp );
    // Ferma l'esecuzione del php
    exit;
}
if ( is_super_admin() )
// echo "<div class='wrap'>";
$sessioneData = array();
$sessionePack = array();
$sessioneColl = array();
$sessioneDurata = array();
$the_queryFormazioni = new WP_Query( array( 'post_type' => 'formazione', 'p' => $frmID ) );
if ( $the_queryFormazioni->have_posts() ) {
    while ( $the_queryFormazioni->have_posts() ) {
        $the_queryFormazioni->the_post();
        $formazTit = get_the_title();
        $formazIdCli = get_post_meta($post->ID, 'formazIdCli', true);
        $formazSessElencoNomiPack = get_post_meta($post->ID, 'formazSessElencoNomiPack', true);
        $formazSessElencoIdColl = get_post_meta($post->ID, 'formazSessElencoIdColl', true);
        $formazSessElencoDataOraInizio = get_post_meta($post->ID, 'formazSessElencoDataOraInizio', true);
        $formazSessElencoSecCons = get_post_meta($post->ID, 'formazSessElencoSecCons', true);
        //dati delle sessioni
        ////////////
        //nome e cognome collaboratori / risorse
        // $sessioneCollIds =array();
        $formazSessElencoIdCollArray = explode(",",$formazSessElencoIdColl);
        foreach($formazSessElencoIdCollArray as $coll) {
            $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'page_id' => $coll ) );
            if ( $the_queryRisorse->have_posts() ) {
                while ( $the_queryRisorse->have_posts() ) {
                    $the_queryRisorse->the_post();
                    $risorsaNome = get_post_meta($post->ID, 'risorsaNome', true);
                    $risorsaCognome = get_post_meta($post->ID, 'risorsaCognome', true);
                    $sessioneColl []= $risorsaNome." ".$risorsaCognome;
                }
            }
        }
        //Nome pacchetti
        $formazSessElencoNomiPackArray = explode(",",$formazSessElencoNomiPack);
        foreach($formazSessElencoNomiPackArray as $pack) {
            $sessionePack []= $pack;
        }
        //data e ora inizio
        $formazSessElencoDataOraInizioArray = explode(",",$formazSessElencoDataOraInizio);
        foreach($formazSessElencoDataOraInizioArray as $inizio) {
            $sessioneData []= $inizio;
        }
        //durata sessione
        $formazSessElencoSecConsArray = explode(",",$formazSessElencoSecCons);
        foreach($formazSessElencoSecConsArray as $durata) {
            $sessioneDurata []= $durata;
        }
        $totale = count($sessioneDurata);
        //nome cliente
        $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $formazIdCli ) );
        if ( $the_queryKli->have_posts() ) {
            while ( $the_queryKli->have_posts() ) {
                $the_queryKli->the_post();
                $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                if ($kliTipo=='azienda') {
                    $kliente = get_post_meta($post->ID, 'kliAziendaNome', true);
                } else {
                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                    $kliente = $kliNome."_".$kliCognome;
                }
            }
            wp_reset_postdata();
        } else {
            $kliente = "cli_ND_";
        }
    }
    wp_reset_postdata();
} else {
    wp_die('Nessuna formazione trovata con l\'ID specificato.');
}

$users_data = array();
$users_data []= array("Data"=>"Data", "Pacchetto"=>"Pacchetto","Formatore"=>"Formatore","Durata"=>"Durata in minuti");

// Verifica che ci siano dati da esportare
if ( $totale > 0 ) {
    for ($c = 0; $c < $totale; $c++) {
        $users_data []= array("Data"=>$sessioneData[$c], "Pacchetto"=>$sessionePack[$c],"Formatore"=>$sessioneColl[$c],"Durata"=>$sessioneDurata[$c]);
    }
} else {
    wp_die('Nessuna sessione trovata per questa formazione.');
}
// echo "Coll<br>";
// echo var_dump($sessioneColl);
// echo "<br>Nomi pack<br>";
// echo var_dump($sessionePack);
// echo "<br>Date<br>";
// echo var_dump($sessioneData);
// echo "<br>Durata<br>";
// echo var_dump($sessioneDurata);            
// echo "<br>$totale<br>";
// echo var_dump($users_data);            
    // echo "</div>";
    $oggi = date_create("Today");//creo data oggi
    $oggiV = $oggi->format("d-m-Y");
    // $titolo = "sessioni_".$oggi;
    $titolo = "sessioni_".$formazTit."_".$kliente."_".$oggiV;
    export_to_csv( $users_data, $titolo );


// get_footer('vuoto');
?>

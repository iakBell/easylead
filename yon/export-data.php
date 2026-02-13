<?php


/*
Template Name: Pagina export csv
*/
/* QUESTA È LA PAGINA GIUSTA PER EXPORT*/
/**
 * Export di dati in formato csv 
 *
 * @param  array  $data_array  Un'array di stringhe, array o oggetti
 * @param  string  $filename  Nome del file da esportare (opzionale)
 */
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
// Prendo i dati degli utenti dal db di WordPress
// $users_data = get_users( array( 'fields' => array( 'user_email', 'display_name' ) ) );
if ( is_super_admin() )
// export_to_csv( $users_data, 'users' );

$the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish' ) );
    if ( $the_queryContratti->have_posts() ) {
        $arrayContr = array();
        $arrayAnno = array();
        $arrayEmitt = array();
        $arrayCli = array();
        $arrayImporti = array();
        $arrayPagati = array();
        $arrayResidui = array();
        while ( $the_queryContratti->have_posts() ) {
            $the_queryContratti->the_post();
            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
            $arrayContr [] = $contrattoNumero; 
            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
            $arrayAnno [] = $contrattoAnno;
            $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
            $arrayEmitt [] = $contrattoEmittente;
            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
            $arrayCli [] = $contrattoCliente;
            $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
            // $importoNettoDot = str_replace(",",".",$contrattoTotImponibile);
            // $importoNetto = number_format($importoNettoDot,2,".","");
            $arrayImporti [] = $contrattoTotImponibile;
            $totale = count($arrayImporti);
        }
    }
    $users_data = array();
    $users_data []= array("contratto", "anno","emittente","cliente","import");
    for ($c = 0; $c < $totale; $c++) {
        $users_data []= array("contratto"=>$arrayContr[$c], "anno"=>$arrayAnno[$c],"emittente"=>$arrayEmitt[$c],"cliente"=>$arrayCli[$c],"import"=>$arrayImporti[$c]);
    }
//----- questo codice funziona --INIZIO
// $users_data = get_users( array( 'fields' => array( 'ID', 'user_email', 'display_name' ) ) );
// foreach ($users_data as $key => $user) {
//     $user_meta = get_user_meta($user->ID);
// }
//----- questo codice funziona --FINE


// foreach ($user_meta as $meta_name => $meta) {


// $users_data[$key]->$meta_name = $meta[0];
// }
export_to_csv( $users_data, 'users_with_meta' );

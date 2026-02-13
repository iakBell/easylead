<?php
/*
Template Name: Export csv
*/
/**
 * Export di dati in formato csv by www.alfonsostriano.it
 *
 * @param  array  $data_array  Un'array di stringhe, array o oggetti
 * @param  string  $filename  Nome del file da esportare (opzionale)
 */
get_header();

echo "<div class='wrap'>";

// Prendo i dati degli utenti dal db di WordPress
// $users_data = get_users( array( 'fields' => array( 'user_email', 'display_name' ) ) );
// if ( is_super_admin() )
//     export_to_csv( $users_data, 'users' );
    // $users_data = get_users( array( 'fields' => array( 'ID', 'user_email', 'display_name' ) ) );// --- OK
    // if ($ruolo == "administrator" || $ruolo == "amministrazione") {
        // } else {
            //     $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish','orderby' => 'meta_value','meta_key' => 'contrattoEmittente','meta_query' => array(array('key' => 'contrattoAutore','value' => $my_user_id ))) );
            // }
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
    for ($c = 0; $c < $totale; $c++) {
        $users_data []= array("contratto"=>$arrayContr[$c], "anno"=>$arrayAnno[$c],"emittente"=>$arrayEmitt[$c],"cliente"=>$arrayCli[$c],"import"=>$arrayImporti[$c]);
    }
    echo "</div>";
    // $users_data []= array( "brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
    // $users_data []= array( "brand"=>"Toyota", "model"=>"Auris", "year"=>2015);
    // $users_data []= array( "Ferrari", "F40", 1980);
    // $users_data []= array( "Alfa", "Arna", 1970);

// foreach ($users_data as $key => $user) {
//     $user_meta = get_user_meta($user->ID);
//     foreach ($user_meta as $meta_name => $meta) {
//         $users_data[$key]->$meta_name = $meta[0];
//     }
// }
if ( is_super_admin() )
export_to_csv( $users_data, 'export' );

get_footer('vuoto');
?>

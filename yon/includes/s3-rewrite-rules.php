<?php
/**
 * Regole di Rewrite per Drive S3
 * 
 * Gestisce gli URL custom per le operazioni S3
 * Aggiungi al functions.php:
 * require_once(get_template_directory() . '/includes/s3-rewrite-rules.php');
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Aggiungi regole di rewrite per le operazioni S3
 */
function s3_drive_add_rewrite_rules() {
    // Carica file S3
    add_rewrite_rule(
        '^carica-file-s3/?$',
        'index.php?s3_action=carica-file',
        'top'
    );
    
    // Nuova cartella S3
    add_rewrite_rule(
        '^nuova-cartella-s3/?$',
        'index.php?s3_action=nuova-cartella',
        'top'
    );
    
    // Modifica cartella S3
    add_rewrite_rule(
        '^modifica-cartella-s3/?$',
        'index.php?s3_action=modifica-cartella',
        'top'
    );
    
    // Elimina cartella S3
    add_rewrite_rule(
        '^elimina-cartella-s3/?$',
        'index.php?s3_action=elimina-cartella',
        'top'
    );
    
    // Elimina file S3
    add_rewrite_rule(
        '^elimina-file-s3/?$',
        'index.php?s3_action=elimina-file',
        'top'
    );
    
    // Sposta file S3
    add_rewrite_rule(
        '^sposta-file-s3/?$',
        'index.php?s3_action=sposta-file',
        'top'
    );
}
add_action('init', 's3_drive_add_rewrite_rules');

/**
 * Aggiungi query vars personalizzate
 */
function s3_drive_query_vars($vars) {
    $vars[] = 's3_action';
    return $vars;
}
add_filter('query_vars', 's3_drive_query_vars');

/**
 * Template redirect per gestire le azioni S3
 */
function s3_drive_template_redirect() {
    $s3_action = get_query_var('s3_action');
    
    // Debug: log per verificare se il template redirect viene chiamato
    error_log('S3 Drive Template Redirect: chiamato - s3_action = ' . ($s3_action ? $s3_action : 'empty'));
    error_log('S3 Drive Template Redirect: REQUEST_URI = ' . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'N/A'));
    error_log('S3 Drive Template Redirect: REQUEST_METHOD = ' . (isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'N/A'));
    
    if (empty($s3_action)) {
        error_log('S3 Drive Template Redirect: s3_action vuoto, esco');
        return;
    }
    
    $template_dir = get_template_directory();
    
    switch ($s3_action) {
        case 'carica-file':
            include($template_dir . '/carica-file-s3.php');
            exit;
            
        case 'nuova-cartella':
            include($template_dir . '/nuova-cartella-s3.php');
            exit;
            
        case 'modifica-cartella':
            error_log('S3 Drive Template Redirect: modifica-cartella chiamato');
            $modifica_file = $template_dir . '/modifica-cartella-s3.php';
            if (file_exists($modifica_file)) {
                error_log('S3 Drive Template Redirect: File trovato, includo: ' . $modifica_file);
                include($modifica_file);
            } else {
                error_log('S3 Drive Error: File modifica-cartella-s3.php non trovato in: ' . $modifica_file);
                wp_die('Errore: File di modifica cartella non trovato');
            }
            exit;
            
        case 'elimina-cartella':
            include($template_dir . '/elimina-cartella-s3.php');
            exit;
            
        case 'elimina-file':
            include($template_dir . '/elimina-file-s3.php');
            exit;
            
        case 'sposta-file':
            include($template_dir . '/sposta-file-s3.php');
            exit;
    }
}
add_action('template_redirect', 's3_drive_template_redirect');

/**
 * Attiva le regole di rewrite dopo l'installazione
 * (da eseguire una volta, poi commentare)
 */
function s3_drive_activate_rewrite_rules() {
    s3_drive_add_rewrite_rules();
    flush_rewrite_rules();
}

/**
 * Flush delle rewrite rules quando necessario
 * Esegue il flush solo se l'opzione s3_rewrite_rules_flushed non è impostata
 */
add_action('init', function() {
    // Forza il flush delle rewrite rules per assicurarsi che siano attive
    // Questo viene eseguito solo una volta
    if (!get_option('s3_rewrite_rules_flushed')) {
        flush_rewrite_rules(false); // false = non aggiorna il database, solo la cache
        update_option('s3_rewrite_rules_flushed', true);
        error_log('S3 Drive: Rewrite rules flushed');
    }
}, 999);


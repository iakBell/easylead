<?php
/**
 * Template Name: Cerca File S3
 * Endpoint per ricerca file su S3 con filtri
 */

// Carica WordPress
$wp_load_path = dirname(__FILE__) . '/../../../../wp-load.php';
if (!file_exists($wp_load_path)) {
    $wp_load_path = dirname(__FILE__) . '/../../../wp-load.php';
}
if (file_exists($wp_load_path)) {
    require_once($wp_load_path);
} else {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'WordPress non trovato']);
    exit;
}

// Verifica utente loggato
if (!is_user_logged_in()) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Accesso non autorizzato']);
    exit;
}

// Verifica nonce (opzionale ma consigliato)
if (isset($_POST['cerca_file_s3_nonce'])) {
    if (!wp_verify_nonce($_POST['cerca_file_s3_nonce'], 'cerca_file_s3_action')) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Verifica di sicurezza fallita']);
        exit;
    }
}

// Carica S3Manager
if (!defined('ABSPATH')) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'ABSPATH non definito']);
    exit;
}

try {
    require_once(get_template_directory() . '/includes/S3Manager.php');
    $s3 = new S3Manager();
    
    if (!$s3->isEnabled()) {
        http_response_code(503);
        echo json_encode(['success' => false, 'error' => 'S3 non abilitato']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Errore caricamento S3Manager: ' . $e->getMessage()]);
    exit;
}

// Recupera parametri di ricerca
$nomeFiltro = isset($_POST['nome']) ? sanitize_text_field($_POST['nome']) : '';
$pesoFiltro = isset($_POST['peso']) ? sanitize_text_field($_POST['peso']) : '';
$dataDal = isset($_POST['dataDal']) ? sanitize_text_field($_POST['dataDal']) : '';
$dataAl = isset($_POST['dataAl']) ? sanitize_text_field($_POST['dataAl']) : '';
$cartellaFiltro = isset($_POST['cartella']) ? sanitize_text_field($_POST['cartella']) : '';

// Lista tutte le cartelle e file
$allFolders = $s3->listFolders();
$allFiles = [];

// Raccogli tutti i file da tutte le cartelle
foreach ($allFolders as $folderName => $folderData) {
    foreach ($folderData['files'] as $file) {
        // Estrai il nome del file dalla chiave se non presente
        if (!isset($file['name']) || empty($file['name'])) {
            $key = $file['key'];
            // Rimuovi il baseFolder e la cartella dal key per ottenere solo il nome file
            $baseFolder = $s3->getBaseFolder();
            $relativeKey = str_replace($baseFolder, '', $key);
            $parts = explode('/', $relativeKey);
            $file['name'] = end($parts);
        }
        $file['folder'] = $folderName ? $folderName : '';
        $allFiles[] = $file;
    }
}

// Applica filtri
$filteredFiles = [];

foreach ($allFiles as $file) {
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileModified = $file['modified'];
    $fileFolder = $file['folder'];
    
    // Filtro per nome
    if (!empty($nomeFiltro)) {
        if (stripos($fileName, $nomeFiltro) === false) {
            continue;
        }
    }
    
    // Filtro per peso (in KB)
    if (!empty($pesoFiltro)) {
        $pesoKB = round($fileSize / 1024, 0);
        if ($pesoKB != intval($pesoFiltro)) {
            continue;
        }
    }
    
    // Filtro per data
    if (!empty($dataDal) || !empty($dataAl)) {
        $fileDate = date('Y-m-d', $fileModified);
        if (!empty($dataDal) && $fileDate < $dataDal) {
            continue;
        }
        if (!empty($dataAl) && $fileDate > $dataAl) {
            continue;
        }
    }
    
    // Filtro per cartella
    if (!empty($cartellaFiltro)) {
        if ($fileFolder !== $cartellaFiltro) {
            continue;
        }
    }
    
    // File passa tutti i filtri
    $filteredFiles[] = $file;
}

// Prepara i risultati per la visualizzazione
$results = [];
foreach ($filteredFiles as $file) {
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileModified = $file['modified'];
    $fileUrl = $file['url'];
    $fileKey = $file['key'];
    $fileFolder = $file['folder'];
    
    // Determina data e ora
    $fileDate = date('Y-m-d', $fileModified);
    $fileTime = date('H:i:s', $fileModified);
    
    // Determina l'estensione per l'icona
    $parts = explode('.', $fileName);
    $ext = (count($parts) > 1) ? strtolower(end($parts)) : '';
    
    // Converti dimensione in KB
    $pesoKB = round($fileSize / 1024, 0);
    
    // Determina se è un'immagine (non PDF)
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
    $isImage = in_array(strtolower($ext), $imageExtensions) && strtolower($ext) !== 'pdf';
    
    $results[] = [
        'name' => $fileName,
        'size' => $pesoKB,
        'date' => $fileDate,
        'time' => $fileTime,
        'folder' => $fileFolder,
        'url' => $fileUrl,
        'key' => $fileKey,
        'ext' => $ext,
        'isImage' => $isImage && $ext !== 'pdf'
    ];
}

// Restituisci risultati come JSON
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'files' => $results,
    'count' => count($results)
]);


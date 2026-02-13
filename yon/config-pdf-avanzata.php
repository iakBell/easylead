<?php
/**
 * Configurazione avanzata per il generatore PDF
 * Personalizza qui le impostazioni del PDF
 */

return [
    // Configurazione mPDF
    'mpdf' => [
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'margin_left' => 15,
        'margin_right' => 15,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 9,
        'margin_footer' => 9,
        'tempDir' => sys_get_temp_dir()
    ],
    
    // Stili CSS personalizzati
    'css' => '
    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        color: #030B6D;
        line-height: 1.4;
    }
    
    .header {
        margin-bottom: 20px;
    }
    
    .emittente {
        width: 50%;
        float: left;
    }
    
    .numero-preventivo {
        width: 50%;
        float: right;
        text-align: right;
    }
    
    .cliente {
        clear: both;
        margin: 20px 0;
    }
    
    .titolo {
        clear: both;
        font-size: 14pt;
        font-weight: bold;
        text-transform: uppercase;
        border-bottom: 2px solid #000;
        margin: 20px 0;
        padding-bottom: 10px;
    }
    
    .prodotti-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    
    .prodotti-header {
        background-color: #7057A8;
        color: white;
        font-weight: bold;
        padding: 8px;
        text-align: center;
    }
    
    .prodotti-row {
        border-bottom: 1px solid #ddd;
        padding: 8px;
    }
    
    .totali-row {
        text-align: right;
        padding: 8px;
        font-weight: bold;
        border-bottom: 1px solid #ddd;
    }
    ',
    
    // Impostazioni di sicurezza
    'security' => [
        'require_login' => true,
        'check_capabilities' => true,
        'allowed_roles' => ['administrator', 'editor'],
        'max_file_size' => '10M'
    ],
    
    // Impostazioni di output
    'output' => [
        'default_action' => 'view', // 'view' o 'download'
        'filename_template' => 'Preventivo_{numero}_{anno}.pdf',
        'add_timestamp' => false
    ]
];
?>

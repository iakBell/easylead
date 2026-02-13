<?php
/*Template name: elenco drive s3*/
?>
<?php 
get_header();

// Carica S3Manager
require_once(get_template_directory() . '/includes/S3Manager.php');
$s3 = new S3Manager();
?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email; 
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    //indice icone per tipi di file
    $icone=array(
        "xls"=>"xls", "xlsx"=>"xls", "csv"=>"csv",
        "pdf"=>"pdf",
        "doc"=>"doc", "docx"=>"doc",
        "ppt"=>"ppt", "pptx"=>"ppt",
        "rtf"=>"text", "txt"=>"text",
        "mp3"=>"audio",
        "mpeg"=>"video", "mp4"=>"video", "mov"=>"video",
        "zip"=>"zip"
    );
    
    // Carica funzioni helper per cartelle S3
    require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');
    
    // Recupera cartelle dal post type "cartelle"
    $cartelle_hierarchy = get_s3_cartelle_hierarchy();
    $cartellePrincipali = $cartelle_hierarchy['principali'];
    $sottocartelle = $cartelle_hierarchy['sottocartelle'];
    
    // Per ogni cartella, recupera i file da S3
    foreach ($cartellePrincipali as $cartella_id => &$cartella_data) {
        $files = get_s3_files_by_cartella($cartella_id, $s3);
        $cartella_data['files'] = $files;
    }
    unset($cartella_data); // Rimuovi riferimento
    
    // Per ogni sottocartella, recupera i file da S3
    foreach ($sottocartelle as $parent_id => &$sottocartelle_group) {
        foreach ($sottocartelle_group as $sottocartella_id => &$sottocartella_data) {
            $files = get_s3_files_by_cartella($sottocartella_id, $s3);
            $sottocartella_data['files'] = $files;
        }
        unset($sottocartella_data);
    }
    unset($sottocartelle_group);
    
    $totCart = count($cartellePrincipali);
    $NOcart = ($totCart == 0) ? 1 : 0;
    
    // Debug: verifica se le cartelle vengono trovate
    if (defined('WP_DEBUG') && WP_DEBUG || (defined('S3_DEBUG') && S3_DEBUG)) {
        error_log('S3 Drive elenco-drive-s3.php: Trovate ' . $totCart . ' cartelle principali dal post type');
        foreach ($cartellePrincipali as $cartella_id => $cartella_data) {
            error_log('S3 Drive elenco-drive-s3.php: Cartella ID ' . $cartella_id . ' ("' . $cartella_data['nome'] . '") ha ' . count($cartella_data['files']) . ' file');
        }
    }
    
    $totCart = count($cartellePrincipali);
    ?>
    
    <div class="wrap pt-0 pt-md-4 position-relative">
        <div class="position-absolute px-3 pb-2 text-center top-0 start-50 translate-middle-x">
            <button type="button" data-bs-toggle="modal" data-bs-target="#info" class="btn font-14 font-400 btn-comincia">
                Info S3 Drive
            </button>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3 order-1">
                    <h1 class="mb-0"><strong>Drive S3</strong></h1>
                    <?php if (!$s3->isEnabled()) { ?>
                        <span class="badge bg-warning text-dark ms-3">S3 Non Configurato</span>
                    <?php } else { ?>
                        <span class="badge bg-success ms-3">S3 Attivo</span>
                    <?php } ?>
                    <button type="button" class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovoFile'>
                        <i class='ph ph-file-plus'></i>
                    </button>
                    <button type="button" class='ms-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCartella'>
                        <i class='ph ph-folder-plus'></i>
                    </button>
                    <!-- <button type="button" class='ms-3 bottoncino-brand' onclick="jQuery('#cartelle').toggle()">
                        <i class='ph ph-folder-open'></i>
                    </button> -->
                </div>
                <div class="col-12 order-5">
                    <div class="table-responsive">
                        <table id="elencoFiles" class="table">
                            <thead>
                                <tr id='elenco_cartella'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Peso</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Ora</th>
                                    <th scope="col">Cartella</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($NOcart == 0 && $totCart > 0) {
                                    // Itera attraverso le cartelle principali
                                    foreach ($cartellePrincipali as $cartella_id => $cartella_data) {
                                        $cartellaNome = $cartella_data['nome'];
                                        // Assicurati che 'files' esista sempre
                                        $files = isset($cartella_data['files']) ? $cartella_data['files'] : [];
                                        $numFile = count($files);
                                        $cartellaSlug = sanitize_title($cartellaNome);
                                        
                                        // Conta anche le sottocartelle se esistono
                                        $numSottocartelle = isset($sottocartelle[$cartella_id]) ? count($sottocartelle[$cartella_id]) : 0;
                                        
                                        // Recupera la descrizione della cartella dal post
                                        $cartellaDescr = $cartella_data['descr'];
                                        
                                        // Riga cartella principale (cliccabile) - visibile inizialmente
                                        ?>
                                        <tr class="cartella-row cartella-principale" data-cartella="<?php echo esc_attr($cartellaSlug); ?>" data-cartella-id="<?php echo esc_attr($cartella_id); ?>" data-cartella-nome="<?php echo esc_attr($cartellaNome); ?>" style="cursor: pointer; background-color: #f8f9fa;">
                                            <td class="fw-bold">
                                                <i class="ph ph-caret-right cartella-icon" style="transition: transform 0.3s; display: inline-block;"></i>
                                                <?php echo esc_html($cartellaNome); ?>
                                            </td>
                                            <td colspan="4">
                                                <?php if (!empty($cartellaDescr)) { ?>
                                                    <div class="mb-1 text-muted small"><?php echo esc_html($cartellaDescr); ?></div>
                                                <?php } ?>
                                                <em>
                                                    <?php 
                                                    if ($numSottocartelle > 0) {
                                                        echo $numSottocartelle . ' sottocartelle, ';
                                                    }
                                                    echo $numFile . ' file';
                                                    ?>
                                                </em>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-start align-items-center">
                                                    <button type="button" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#rinominaCartella" 
                                                            class="bottoncino-arancione" 
                                                            title="Modifica cartella"
                                                            onclick="event.stopPropagation(); 
                                                                    var cartellaID = '<?php echo esc_js($cartella_id); ?>';
                                                                    var cartellaNome = '<?php echo esc_js($cartellaNome); ?>';
                                                                    var cartellaDescr = '<?php echo esc_js($cartellaDescr); ?>';
                                                                    jQuery('#rinominaCartellaID').val(cartellaID);
                                                                    jQuery('#rinominaCartellaNome').val(cartellaNome);
                                                                    jQuery('#rinominaCartellaDescr').val(cartellaDescr || '');">
                                                        <i class="ph ph-note-pencil"></i>
                                                    </button>
                                                    <button type="button" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#eliminaCartella" 
                                                            class="<?php echo ($numFile == 0 && $numSottocartelle == 0) ? 'bottoncino-rosso' : 'bottoncino-grigio'; ?> ms-3" 
                                                            onclick="event.stopPropagation(); jQuery('#eliminaCartellaID').val('<?php echo esc_js($cartella_id); ?>'); jQuery('#eliminaCartellaNome').html('<?php echo esc_js($cartellaNome); ?>');"
                                                            <?php echo ($numFile > 0 || $numSottocartelle > 0) ? 'disabled' : ''; ?>>
                                                        <i class="ph ph-folder-minus"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                        
                                        // File della cartella principale (nascosti inizialmente, mostrati prima delle sottocartelle)
                                        if (count($files) > 0) {
                                            foreach ($files as $file) {
                                            $fileName = $file['name'];
                                            $s3Key = $file['key'];
                                            $fileSize = $file['size'];
                                            $fileModified = $file['modified'];
                                            $fileUrl = $file['url'];
                                            
                                            // Determina data e ora
                                            $fileDate = date('Y-m-d', $fileModified);
                                            $fileTime = date('H:i:s', $fileModified);
                                                
                                                // Determina l'estensione
                                            $scomponiNome = explode(".", $fileName);
                                                $scomponiNomeTot = count($scomponiNome);
                                            $tipoFileExt = ($scomponiNomeTot > 1) ? strtolower($scomponiNome[$scomponiNomeTot-1]) : '';
                                                $tipoFile = isset($icone[$tipoFileExt]) ? $icone[$tipoFileExt] : 'text';
                                                
                                                // Converti dimensione in KB
                                                $pesoFileKb = round($fileSize / 1024, 0);
                                                
                                            // Determina MIME type dall'estensione
                                            $fileMime = '';
                                            $isImage = false;
                                            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                            if ($tipoFileExt) {
                                                $mimeTypes = [
                                                    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
                                                    'gif' => 'image/gif', 'webp' => 'image/webp', 'bmp' => 'image/bmp',
                                                    'pdf' => 'application/pdf',
                                                    'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                    'xls' => 'application/vnd.ms-excel', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                                    'ppt' => 'application/vnd.ms-powerpoint', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                                    'txt' => 'text/plain', 'csv' => 'text/csv',
                                                    'zip' => 'application/zip',
                                                    'mp4' => 'video/mp4', 'mov' => 'video/quicktime',
                                                    'mp3' => 'audio/mpeg'
                                                ];
                                                $fileMime = isset($mimeTypes[$tipoFileExt]) ? $mimeTypes[$tipoFileExt] : 'application/octet-stream';
                                                $isImage = in_array(strtolower($tipoFileExt), $imageExtensions);
                                            }
                                            
                                            // Verifica che l'URL sia valido
                                            if (empty($fileUrl)) {
                                                error_log('S3 Drive Warning: Empty URL for file ' . $fileName . ' with key ' . $s3Key);
                                                $fileUrl = '#';
                                            }
                                            
                                            // Verifica che l'URL sia valido
                                            if (empty($fileUrl)) {
                                                error_log('S3 Drive Warning: Empty URL for file ' . $fileName . ' with key ' . $s3Key);
                                                $fileUrl = '#';
                                            }
                                            
                                            // Debug: verifica URL e tipo file
                                            if (defined('S3_DEBUG') && S3_DEBUG) {
                                                error_log('S3 Drive File: ' . $fileName . ' | Ext: ' . $tipoFileExt . ' | IsImage: ' . ($isImage ? 'YES' : 'NO') . ' | URL: ' . $fileUrl);
                                            }
                                            ?>
                                            <tr class="documento file-row" data-cartella="<?php echo esc_attr($cartellaSlug); ?>" style="display: none; background-color: rgb(238, 238, 238);">
                                                <td class="documentoNome bg-transparent"><div class=" d-flex justify-content-start align-items-center">
                                                        <?php if (!$isImage || $tipoFileExt == "pdf") { ?>
                                                        <div class='ratio ratio-1x1 me-3 bg-secondary' style='width:80px; height:80px;'></div>
                                                        <?php } else { ?>
                                                        <div class='ratio ratio-1x1 overflow-hidden me-3' style='width:80px; height:80px;'>
                                                            <a href='<?php echo esc_url($fileUrl); ?>' target='_blank' data-lightbox='image-s3' title='<?php echo esc_attr($fileName); ?>'>
                                                                <img src='<?php echo esc_url($fileUrl); ?>' alt='<?php echo esc_attr($fileName); ?>' class='object-fit-cover w-100 h-100' onerror="this.onerror=null; this.parentElement.parentElement.innerHTML='<div class=\'ratio ratio-1x1 me-3 bg-secondary\' style=\'width:80px; height:80px;\'></div>';">
                                                                </a>
                                                            </div>
                                                        <?php } ?>
                                                    <?php echo esc_html($fileName); ?>
                                                    </div>
                                                    </td>
                                                <td class="documentoPeso bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $pesoFileKb; ?> kb</div></td>
                                                <td class="documentoData bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $fileDate; ?></div></td>
                                                <td class="documentoOra bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $fileTime; ?></div></td>
                                                <td class="documentoCartella bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo esc_html($cartellaNome); ?></div></td>
                                                <td class="documentoAzioni bg-transparent">
                                                        <div class="d-flex justify-content-start align-items-center">
                                                            <?php if (!$isImage || $tipoFileExt == "pdf") { ?>
                                                                <button type="button" class="bottoncino-grigio" title="Anteprima non disponibile">
                                                                    <i class="ph ph-eye"></i>
                                                                </button>
                                                            <?php } else { ?>
                                                                <a href="<?php echo esc_url($fileUrl); ?>" target="_blank" class="bottoncino-brand" data-lightbox="image-s3" title="Vedi anteprima">
                                                                    <i class="ph ph-eye"></i>
                                                                </a>
                                                            <?php } ?>
                                                            <a href="<?php echo esc_url($fileUrl); ?>" download class="bottoncino-verde ms-3" title="Scarica file">
                                                                <i class="ph ph-download-simple"></i>
                                                            </a>
                                                        <button type="button" 
                                                                class="bottoncino-brand ms-3" 
                                                                title="Sposta file"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#spostaFile"
                                                                onclick="jQuery('#spostaFileId').val('<?php echo esc_js($s3Key); ?>');jQuery('#spostaFileName').text('<?php echo esc_js($fileName); ?>');jQuery('#spostaFileCartellaCorrente').val('<?php echo esc_js($cartella_id); ?>');">
                                                            <i class="ph ph-share"></i>
                                                        </button>
                                                            <button type="button" title="Elimina file" 
                                                                    data-bs-toggle='modal' 
                                                                    data-bs-target='#eliminaFile' 
                                                                    class="bottoncino-rosso ms-3" 
                                                                onclick="jQuery('#eliminaFileId').val('<?php echo esc_js($s3Key); ?>');jQuery('#fileDaEliminare').text('<?php echo esc_js($fileName); ?>')">
                                                                <i class="ph ph-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                            }
                                        } else {
                                            // Cartella principale vuota (ma può avere sottocartelle)
                                            if (!isset($sottocartelle[$cartella_id]) || count($sottocartelle[$cartella_id]) == 0) {
                                            ?>
                                            <tr class="file-row" data-cartella="<?php echo esc_attr($cartellaSlug); ?>" style="display: none;">
                                                <td colspan="6" class="text-center text-muted">
                                                    <em>Nessun file in questa cartella</em>
                                                </td>
                                            </tr>
                                            <?php
                                            }
                                        }
                                        
                                        // Sottocartelle della cartella principale (nascoste inizialmente, mostrate dopo i file)
                                        if (isset($sottocartelle[$cartella_id]) && count($sottocartelle[$cartella_id]) > 0) {
                                            foreach ($sottocartelle[$cartella_id] as $sottocartella_id => $sottocartella_data) {
                                                $sottocartellaNome = $sottocartella_data['nome'];
                                                $sottoFiles = isset($sottocartella_data['files']) ? $sottocartella_data['files'] : [];
                                                $sottoNumFile = count($sottoFiles);
                                                $sottocartellaSlug = sanitize_title($sottocartellaNome);
                                                // Il nome è già solo quello della sottocartella (non include il padre)
                                                $sottocartellaNomeBreve = $sottocartellaNome;
                                                
                                                // Recupera la descrizione della sottocartella dal post
                                                $sottocartellaDescr = $sottocartella_data['descr'];
                                                
                                                ?>
                                                <tr class="sottocartella-row" data-cartella-padre="<?php echo esc_attr($cartellaSlug); ?>" data-cartella="<?php echo esc_attr($sottocartellaSlug); ?>" data-cartella-id="<?php echo esc_attr($sottocartella_id); ?>" data-cartella-nome="<?php echo esc_attr($sottocartellaNome); ?>" style="display: none; cursor: pointer; background-color: #f7f7f7; padding-left: 30px;">
                                                    <td class="fw-bold bg-transparent">
                                                        <i class="ph ph-caret-right sottocartella-icon" style="transition: transform 0.3s; display: inline-block;"></i>
                                                        <i class="ph ph-arrow-bend-down-right ms-2"></i>
                                                        <?php echo esc_html($sottocartellaNomeBreve); ?>
                                                    </td>
                                                    <td colspan="4" class="bg-transparent">
                                                        <?php if (!empty($sottocartellaDescr)) { ?>
                                                            <div class="mb-1 text-muted small"><?php echo esc_html($sottocartellaDescr); ?></div>
                                                        <?php } ?>
                                                        <em><?php echo $sottoNumFile; ?> file</em>
                                                    </td>
                                                    <td class="bg-transparent">
                                                        <div class="d-flex justify-content-start align-items-center">
                                                            <button type="button" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#rinominaCartella" 
                                                                    class="bottoncino-arancione" 
                                                                    title="Modifica cartella"
                                                                    onclick="event.stopPropagation(); 
                                                                            var sottocartellaID = '<?php echo esc_js($sottocartella_id); ?>';
                                                                            var sottocartellaNome = '<?php echo esc_js($sottocartellaNome); ?>';
                                                                            var sottocartellaDescr = '<?php echo esc_js($sottocartellaDescr); ?>';
                                                                            var sottocartellaNomeBreve = '<?php echo esc_js($sottocartellaNomeBreve); ?>';
                                                                            jQuery('#rinominaCartellaID').val(sottocartellaID);
                                                                            jQuery('#rinominaCartellaNome').val(sottocartellaNomeBreve);
                                                                            jQuery('#rinominaCartellaDescr').val(sottocartellaDescr || '');">
                                                                <i class="ph ph-note-pencil"></i>
                                                            </button>
                                                            <button type="button" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#eliminaCartella" 
                                                                    class="<?php echo ($sottoNumFile == 0) ? 'bottoncino-rosso' : 'bottoncino-grigio'; ?> ms-3" 
                                                                    onclick="event.stopPropagation(); jQuery('#eliminaCartellaID').val('<?php echo esc_js($sottocartella_id); ?>'); jQuery('#eliminaCartellaNome').html('<?php echo esc_js($sottocartellaNome); ?>');"
                                                                    <?php echo ($sottoNumFile > 0) ? 'disabled' : ''; ?>>
                                                                <i class="ph ph-folder-minus"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                                // File della sottocartella (nascosti inizialmente)
                                                if (count($sottoFiles) > 0) {
                                                    foreach ($sottoFiles as $file) {
                                                        $fileName = $file['name'];
                                                        $s3Key = $file['key'];
                                                        $fileSize = $file['size'];
                                                        $fileModified = $file['modified'];
                                                        $fileUrl = $file['url'];
                                                        
                                                        // Determina data e ora
                                                        $fileDate = date('Y-m-d', $fileModified);
                                                        $fileTime = date('H:i:s', $fileModified);
                                                        
                                                        // Determina l'estensione
                                                        $scomponiNome = explode(".", $fileName);
                                                        $scomponiNomeTot = count($scomponiNome);
                                                        $tipoFileExt = ($scomponiNomeTot > 1) ? strtolower($scomponiNome[$scomponiNomeTot-1]) : '';
                                                        $tipoFile = isset($icone[$tipoFileExt]) ? $icone[$tipoFileExt] : 'text';
                                                        
                                                        // Converti dimensione in KB
                                                        $pesoFileKb = round($fileSize / 1024, 0);
                                                        
                                                        // Determina MIME type dall'estensione
                                                        $fileMime = '';
                                                        $isImage = false;
                                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                                                        if ($tipoFileExt) {
                                                            $mimeTypes = [
                                                                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
                                                                'gif' => 'image/gif', 'webp' => 'image/webp', 'bmp' => 'image/bmp',
                                                                'pdf' => 'application/pdf',
                                                                'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                                'xls' => 'application/vnd.ms-excel', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                                                'ppt' => 'application/vnd.ms-powerpoint', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                                                'txt' => 'text/plain', 'csv' => 'text/csv',
                                                                'zip' => 'application/zip',
                                                                'mp4' => 'video/mp4', 'mov' => 'video/quicktime',
                                                                'mp3' => 'audio/mpeg'
                                                            ];
                                                            $fileMime = isset($mimeTypes[$tipoFileExt]) ? $mimeTypes[$tipoFileExt] : 'application/octet-stream';
                                                            $isImage = in_array(strtolower($tipoFileExt), $imageExtensions);
                                                        }
                                                        
                                                        // Verifica che l'URL sia valido
                                                        if (empty($fileUrl)) {
                                                            $fileUrl = '#';
                                                        }
                                                        ?>
                                                        <tr class="documento file-row sottocartella-file-row" data-cartella-padre="<?php echo esc_attr($cartellaSlug); ?>" data-cartella="<?php echo esc_attr($sottocartellaSlug); ?>" style="display: none; background-color: rgb(238, 238, 238); padding-left: 40px;">
                                                            <td class="documentoNome bg-transparent"><div class="d-flex justify-content-start align-items-center">
                                                                <?php if (!$isImage || $tipoFileExt == "pdf") { ?>
                                                                    <div class='ratio ratio-1x1 me-3 bg-secondary' style='width:80px; height:80px;'></div>
                                                                <?php } else { ?>
                                                                    <div class='ratio ratio-1x1 overflow-hidden me-3' style='width:80px; height:80px;'>
                                                                        <a href='<?php echo esc_url($fileUrl); ?>' target='_blank' data-lightbox='image-s3' title='<?php echo esc_attr($fileName); ?>'>
                                                                            <img src='<?php echo esc_url($fileUrl); ?>' alt='<?php echo esc_attr($fileName); ?>' class='object-fit-cover w-100 h-100' onerror="this.onerror=null; this.parentElement.parentElement.innerHTML='<div class=\'ratio ratio-1x1 me-3 bg-secondary\' style=\'width:80px; height:80px;\'></div>';">
                                                                        </a>
                                                                    </div>
                                                                <?php } ?>
                                                                <?php echo esc_html($fileName); ?>
                                                                </div>
                                                            </td>
                                                            <td class="documentoPeso bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $pesoFileKb; ?> kb</div></td>
                                                            <td class="documentoData bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $fileDate; ?></div></td>
                                                            <td class="documentoOra bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo $fileTime; ?></div></td>
                                                            <td class="documentoCartella bg-transparent"><div class="d-flex justify-content-start align-items-center"><?php echo esc_html($sottocartellaNome); ?></div></td>
                                                            <td class="documentoAzioni bg-transparent">
                                                                <div class="d-flex justify-content-start align-items-center">
                                                                    <?php if (!$isImage || $tipoFileExt == "pdf") { ?>
                                                                        <button type="button" class="bottoncino-grigio" title="Anteprima non disponibile">
                                                                            <i class="ph ph-eye"></i>
                                                                        </button>
                                                                    <?php } else { ?>
                                                                        <a href="<?php echo esc_url($fileUrl); ?>" target="_blank" class="bottoncino-brand" data-lightbox="image-s3" title="Vedi anteprima">
                                                                            <i class="ph ph-eye"></i>
                                                                        </a>
                                                                    <?php } ?>
                                                                    <a href="<?php echo esc_url($fileUrl); ?>" download class="bottoncino-verde ms-3" title="Scarica file">
                                                                        <i class="ph ph-download-simple"></i>
                                                                    </a>
                                                                    <button type="button" 
                                                                            class="bottoncino-brand ms-3" 
                                                                            title="Sposta file"
                                                                            data-bs-toggle="modal" 
                                                                            data-bs-target="#spostaFile"
                                                                            onclick="jQuery('#spostaFileId').val('<?php echo esc_js($s3Key); ?>');jQuery('#spostaFileName').text('<?php echo esc_js($fileName); ?>');jQuery('#spostaFileCartellaCorrente').val('<?php echo esc_js($sottocartella_id); ?>');">
                                                                        <i class="ph ph-share"></i>
                                                                    </button>
                                                                    <button type="button" title="Elimina file" 
                                                                            data-bs-toggle='modal' 
                                                                            data-bs-target='#eliminaFile' 
                                                                            class="bottoncino-rosso ms-3" 
                                                                            onclick="jQuery('#eliminaFileId').val('<?php echo esc_js($s3Key); ?>');jQuery('#fileDaEliminare').text('<?php echo esc_js($fileName); ?>')">
                                                                        <i class="ph ph-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center'>Per iniziare, crea una cartella</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- ELENCO CARTELLE -->
                <div id="cartelle" class="col-12 order-2 py-3 border-top border-bottom my-3 bg-white" style="display:none">
                    <h4 class="font-600 mb-3">Elenco cartelle S3</h4>
                    <div class="d-flex flex-wrap justify-content-start align-items-center">
                        <?php
                        if ($NOcart == 0 && count($cartellePrincipali) > 0) {
                            foreach ($cartellePrincipali as $cartella_id => $cartella_data) {
                                $cartellaNome = $cartella_data['nome'];
                                $numFile = isset($cartella_data['files']) ? count($cartella_data['files']) : 0;
                                $numSottocartelle = isset($sottocartelle[$cartella_id]) ? count($sottocartelle[$cartella_id]) : 0;
                                $pueliminare = ($numFile == 0 && $numSottocartelle == 0);
                                ?>
                                <div class='col-12 col-md-3 mb-4 position-relative'>
                                    <div style='height:10px;top: -9px;left: 0px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div>
                                    <div class='border p-2 bg-light d-flex justify-content-center align-items-start flex-column me-3' style='height:140px;border-radius:0 8px 0 0'>
                                        <p class='font-12 mb-0'>
                                            <span class='font-14 text-black'><?php echo esc_html($cartellaNome); ?></span><br>
                                            <em>
                                                <?php 
                                                if ($numSottocartelle > 0) {
                                                    echo $numSottocartelle . ' sottocartelle, ';
                                                }
                                                echo $numFile . ' file';
                                                ?>
                                            </em>
                                        </p>
                                        <div class='mt-auto d-flex justify-content-evenly align-items-center w-100'>
                                            <?php if ($pueliminare) { ?>
                                                <button type='button' data-bs-toggle='modal' data-bs-target='#eliminaCartella' class='bottoncino-rosso' 
                                                        onclick='jQuery("#eliminaCartellaID").val("<?php echo esc_js($cartella_id); ?>");
                                                                jQuery("#eliminaCartellaNome").text("<?php echo esc_js($cartellaNome); ?>")'
                                                        title="Elimina cartella">
                                                    <i class='ph ph-trash'></i>
                                                </button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                        <div class='col-12 col-md-3 mb-3 border p-2 bg-light position-relative d-flex justify-content-center align-items-center' style='height:140px;border-radius:0 8px 0 0'>
                            <div style='height:10px;top: -10px;left: -1px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div>
                            <button type="button" class='bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCartella'>
                                <i class='ph ph-plus'></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- FILTRI -->
                <div class="col-12 order-4 mb-3">
                    <div class="d-flex align-items-center flex-wrap flex-md-nowrap">
                        <div class="mb-3 flex-fill flex-shrink-1"><i class="ph ph-magnifying-glass"></i></div>
                        <input name="cercaFileNome" id="cercaFileNome" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               placeholder="nome..." data-filter="nome">
                        <input name="cercaFilePeso" id="cercaFilePeso" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               placeholder="peso in kb..." data-filter="peso">
                        <div class="mb-3 mx-2">dal:</div>
                        <input name="cercaFileDal" id="cercaFileDal" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               data-filter="dataDal">                    
                        <div class="mb-3 mx-2">al:</div>
                        <input name="cercaFileAl" id="cercaFileAl" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               data-filter="dataAl">                    
                        <select name="cercaUserResp" id="cercaUserResp" class="form-select font-14 flex-fill ms-2 mb-3" 
                                data-filter="cartella">
                            <option value="">Scegli cartella...</option>
                            <?php
                            if ($NOcart == 0 && count($cartellePrincipali) > 0) {
                                // Funzione helper per costruire il nome visualizzato con gerarchia
                                function get_cartella_display_name_for_filter($post, $all_posts, $prefix = '') {
                                    $name = $prefix . $post->post_title;
                                    if ($post->post_parent > 0) {
                                        foreach ($all_posts as $parent) {
                                            if ($parent->ID == $post->post_parent) {
                                                return get_cartella_display_name_for_filter($parent, $all_posts, $prefix . ' → ');
                                            }
                                        }
                                    }
                                    return $name;
                                }
                                
                                // Ottieni tutti i post cartelle per il filtro
                                $all_cartelle_posts = get_posts(array(
                                    'post_type' => 'cartelle',
                                    'posts_per_page' => -1,
                                    'post_status' => 'publish',
                                    'orderby' => 'title',
                                    'order' => 'ASC'
                                ));
                                
                                // Mostra tutte le cartelle (principali e nidificate) nel filtro
                                foreach ($all_cartelle_posts as $cartella_post) {
                                    $display_name = get_cartella_display_name_for_filter($cartella_post, $all_cartelle_posts);
                                    echo "<option value='" . esc_attr($cartella_post->ID) . "'>" . esc_html($display_name) . "</option>";
                                }
                            }
                            ?>
                        </select>
                        <button type="button" id="resetFiltriS3" class="bottoncino-arancione ms-2 mb-3">
                            <i class="ph-bold ph-arrows-clockwise"></i>
                        </button>
                        <div id="searchLoaderS3" class="mb-3 ms-2 d-none">
                            <div class="spinner-border spinner-border-sm text-verde" role="status">
                                <span class="visually-hidden">Ricerca...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php 
    // Includi le modali
    include(get_template_directory() . '/includes/modali-drive-s3.php');
    ?>
    
    <script>
    // Array icone per tipi di file (deve corrispondere a quello PHP)
    const iconeFile = {
        "xls": "xls", "xlsx": "xls", "csv": "csv",
        "pdf": "pdf",
        "doc": "doc", "docx": "doc",
        "ppt": "ppt", "pptx": "ppt",
        "rtf": "text", "txt": "text",
        "mp3": "audio",
        "mpeg": "video", "mp4": "video", "mov": "video",
        "zip": "zip"
    };
    
    jQuery(document).ready(function($) {
        let searchTimeout;
        let isSearchActive = false;
        let isResetting = false; // Flag per evitare interferenze durante il reset
        
        // Funzione helper per escape HTML
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        
        // Funzione per ricostruire l'HTML della tabella dai dati del server
        function rebuildTableHTML(data) {
            let html = '';
            
            // Itera attraverso le cartelle principali
            if (data.cartellePrincipali && data.cartellePrincipali.length > 0) {
                data.cartellePrincipali.forEach(function(cartella) {
                    const cartellaNome = escapeHtml(cartella.nome);
                    const cartellaSlug = cartella.slug;
                    const numFile = cartella.numFile || 0;
                    const numSottocartelle = cartella.numSottocartelle || 0;
                    
                    // Recupera la descrizione della cartella
                    const cartellaDescr = (s3FolderDescriptions && s3FolderDescriptions[cartellaNome]) ? escapeHtml(s3FolderDescriptions[cartellaNome]) : '';
                    
                    // Riga cartella principale
                    html += '<tr class="cartella-row cartella-principale" data-cartella="' + escapeHtml(cartellaSlug) + '" data-cartella-nome="' + escapeHtml(cartellaNome) + '" style="cursor: pointer; background-color: #f8f9fa;">';
                    html += '<td class="fw-bold">';
                    html += '<i class="ph ph-caret-right cartella-icon" style="transition: transform 0.3s; display: inline-block;"></i>';
                    html += cartellaNome;
                    html += '</td>';
                    html += '<td colspan="4">';
                    if (cartellaDescr) {
                        html += '<div class="mb-1 text-muted small">' + cartellaDescr + '</div>';
                    }
                    html += '<em>';
                    if (numSottocartelle > 0) {
                        html += numSottocartelle + ' sottocartelle, ';
                    }
                    html += numFile + ' file';
                    html += '</em></td>';
                    html += '<td>';
                    html += '<button type="button" data-bs-toggle="modal" data-bs-target="#eliminaCartella" class="' + ((numFile == 0 && numSottocartelle == 0) ? 'bottoncino-rosso' : 'bottoncino-grigio') + '" onclick="event.stopPropagation(); jQuery(\'#eliminaCartellaID\').val(\'' + escapeHtml(cartellaNome) + '\'); jQuery(\'#eliminaCartellaNome\').html(\'' + escapeHtml(cartellaNome) + '\');" ' + ((numFile > 0 || numSottocartelle > 0) ? 'disabled' : '') + '>';
                    html += '<i class="ph ph-folder-minus"></i>';
                    html += '</button>';
                    html += '</td>';
                    html += '</tr>';
                    
                    // File della cartella principale (nascosti inizialmente, mostrati prima delle sottocartelle)
                    if (cartella.files && cartella.files.length > 0) {
                        cartella.files.forEach(function(file) {
                            html += buildFileRow(file, cartellaSlug, null, cartella.id || cartellaNome, false);
                        });
                    }
                    
                    // Sottocartelle (nascoste inizialmente, mostrate dopo i file della cartella principale)
                    if (data.sottocartelle && data.sottocartelle.length > 0) {
                        data.sottocartelle.forEach(function(sottocartella) {
                            if (sottocartella.padreNome === cartella.nome) {
                                const sottocartellaNome = escapeHtml(sottocartella.nome);
                                const sottocartellaNomeBreve = escapeHtml(sottocartella.nomeBreve);
                                const sottocartellaSlug = sottocartella.slug;
                                const sottoNumFile = sottocartella.numFile || 0;
                                
                                html += '<tr class="sottocartella-row" data-cartella-padre="' + escapeHtml(cartellaSlug) + '" data-cartella="' + escapeHtml(sottocartellaSlug) + '" data-cartella-nome="' + escapeHtml(sottocartellaNome) + '" style="display: none; cursor: pointer; background-color: #f7f7f7; padding-left: 30px;">';
                                html += '<td class="fw-bold bg-transparent">';
                                html += '<i class="ph ph-caret-right sottocartella-icon" style="transition: transform 0.3s; display: inline-block;"></i>';
                                html += '<i class="ph ph-arrow-bend-down-right ms-2"></i>';
                                html += sottocartellaNomeBreve;
                                html += '</td>';
                                // Recupera la descrizione della sottocartella
                                const sottocartellaDescr = (s3FolderDescriptions && s3FolderDescriptions[sottocartellaNome]) ? escapeHtml(s3FolderDescriptions[sottocartellaNome]) : '';
                                
                                html += '<td colspan="4" class="bg-transparent">';
                                if (sottocartellaDescr) {
                                    html += '<div class="mb-1 text-muted small">' + sottocartellaDescr + '</div>';
                                }
                                html += '<em>' + sottoNumFile + ' file</em></td>';
                                html += '<td class="bg-transparent">';
                                html += '<button type="button" data-bs-toggle="modal" data-bs-target="#eliminaCartella" class="' + ((sottoNumFile == 0) ? 'bottoncino-rosso' : 'bottoncino-grigio') + '" onclick="event.stopPropagation(); jQuery(\'#eliminaCartellaID\').val(\'' + escapeHtml(sottocartellaNome) + '\'); jQuery(\'#eliminaCartellaNome\').html(\'' + escapeHtml(sottocartellaNome.replace(/\//g, ' <i class=\\"ph ph-arrow-right\\" style=\\"font-size: 0.8em;\\"></i> ')) + '\');" ' + ((sottoNumFile > 0) ? 'disabled' : '') + '>';
                                html += '<i class="ph ph-folder-minus"></i>';
                                html += '</button>';
                                html += '</td>';
                                html += '</tr>';
                                
                                // File della sottocartella (nascosti inizialmente)
                                if (sottocartella.files && sottocartella.files.length > 0) {
                                    sottocartella.files.forEach(function(file) {
                                        html += buildFileRow(file, cartellaSlug, sottocartellaSlug, sottocartellaNome, true);
                                    });
                                }
                            }
                        });
                    }
                });
            }
            
            return html;
        }
        
        // Funzione per costruire una riga file
        function buildFileRow(file, cartellaSlug, sottocartellaSlug, cartellaNome, isSubfolderFile) {
            const fileNameEscaped = escapeHtml(file.name);
            const fileNameForJs = String(file.name).replace(/'/g, "\\'").replace(/"/g, '\\"');
            const fileKey = escapeHtml(file.key);
            const fileUrl = escapeHtml(file.url);
            const fileSize = file.size || 0;
            const fileDate = escapeHtml(file.date || '');
            const fileTime = escapeHtml(file.time || '');
            const isImage = file.isImage && file.ext !== 'pdf';
            const fileExt = file.ext || '';
            const cartellaNomeEscaped = escapeHtml(cartellaNome);
            const cartellaNomeForJs = String(cartellaNome).replace(/'/g, "\\'").replace(/"/g, '\\"');
            
            let html = '';
            const rowClass = isSubfolderFile ? 'documento file-row sottocartella-file-row' : 'documento file-row';
            const dataAttrs = isSubfolderFile 
                ? 'data-cartella-padre="' + escapeHtml(cartellaSlug) + '" data-cartella="' + escapeHtml(sottocartellaSlug) + '"'
                : 'data-cartella="' + escapeHtml(cartellaSlug) + '"';
            const bgColor = 'rgb(238, 238, 238)';
            const padding = isSubfolderFile ? '40px' : '0';
            
            html += '<tr class="' + rowClass + '" ' + dataAttrs + ' style="display: none; background-color: ' + bgColor + '; padding-left: ' + padding + ';">';
            html += '<td class="documentoNome bg-transparent"><div class="d-flex justify-content-start align-items-center">';
            
            if (!isImage || fileExt === "pdf") {
                html += '<div class="ratio ratio-1x1 me-3 bg-secondary" style="width:80px; height:80px;"></div>';
            } else {
                html += '<div class="ratio ratio-1x1 overflow-hidden me-3" style="width:80px; height:80px;">';
                html += '<a href="' + fileUrl + '" target="_blank" data-lightbox="image-s3" title="' + fileNameEscaped + '">';
                html += '<img src="' + fileUrl + '" alt="' + fileNameEscaped + '" class="object-fit-cover w-100 h-100" data-image-error="true">';
                html += '</a></div>';
            }
            
            html += fileNameEscaped;
            html += '</div></td>';
            html += '<td class="documentoPeso bg-transparent"><div class="d-flex justify-content-start align-items-center">' + fileSize + ' kb</div></td>';
            html += '<td class="documentoData bg-transparent"><div class="d-flex justify-content-start align-items-center">' + fileDate + '</div></td>';
            html += '<td class="documentoOra bg-transparent"><div class="d-flex justify-content-start align-items-center">' + fileTime + '</div></td>';
            html += '<td class="documentoCartella bg-transparent"><div class="d-flex justify-content-start align-items-center">' + cartellaNomeEscaped + '</div></td>';
            html += '<td class="documentoAzioni bg-transparent">';
            html += '<div class="d-flex justify-content-start align-items-center">';
            
            if (!isImage || fileExt === "pdf") {
                html += '<button type="button" class="bottoncino-grigio" title="Anteprima non disponibile"><i class="ph ph-eye"></i></button>';
            } else {
                html += '<a href="' + fileUrl + '" target="_blank" class="bottoncino-brand" data-lightbox="image-s3" title="Vedi anteprima"><i class="ph ph-eye"></i></a>';
            }
            
            html += '<a href="' + fileUrl + '" download class="bottoncino-verde ms-3" title="Scarica file"><i class="ph ph-download-simple"></i></a>';
            html += '<button type="button" class="bottoncino-brand ms-3" title="Sposta file" data-bs-toggle="modal" data-bs-target="#spostaFile" onclick="jQuery(\'#spostaFileId\').val(\'' + fileKey + '\');jQuery(\'#spostaFileName\').text(\'' + fileNameForJs + '\');jQuery(\'#spostaFileCartellaCorrente\').val(\'' + cartellaNomeForJs + '\');"><i class="ph ph-share"></i></button>';
            html += '<button type="button" title="Elimina file" data-bs-toggle="modal" data-bs-target="#eliminaFile" class="bottoncino-rosso ms-3" onclick="jQuery(\'#eliminaFileId\').val(\'' + fileKey + '\');jQuery(\'#fileDaEliminare\').text(\'' + fileNameForJs + '\')"><i class="ph ph-trash"></i></button>';
            html += '</div></td>';
            html += '</tr>';
            
            return html;
        }
        
        // Funzione per eseguire la ricerca su S3
        function eseguiRicercaS3() {
            // Mostra loader
            $('#searchLoaderS3').removeClass('d-none');
            
            // Raccogli valori filtri
            const filtri = {
                nome: $('#cercaFileNome').val().trim(),
                peso: $('#cercaFilePeso').val().trim(),
                dataDal: $('#cercaFileDal').val(),
                dataAl: $('#cercaFileAl').val(),
                cartella: $('#cercaUserResp').val()
            };
            
            // Verifica se almeno un filtro è attivo
            const hasFilters = filtri.nome || filtri.peso || filtri.dataDal || filtri.dataAl || filtri.cartella;
            
            if (!hasFilters) {
                // Nessun filtro attivo, ricarica le cartelle dal server
                reloadFoldersFromServer();
                return;
            }
            
            isSearchActive = true;
            
            // Prepara dati POST
            const formData = new FormData();
            formData.append('nome', filtri.nome);
            formData.append('peso', filtri.peso);
            formData.append('dataDal', filtri.dataDal);
            formData.append('dataAl', filtri.dataAl);
            formData.append('cartella', filtri.cartella);
            formData.append('cerca_file_s3_nonce', '<?php echo wp_create_nonce("cerca_file_s3_action"); ?>');
            
            // Chiamata AJAX
            $.ajax({
                url: '<?php echo admin_url("admin-ajax.php"); ?>?action=cerca_file_s3',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $('#searchLoaderS3').addClass('d-none');
                    
                    if (response.success && response.data && response.data.files) {
                        const files = response.data.files;
                        // Nascondi tutte le righe delle cartelle durante la ricerca
                        $('.cartella-row, .sottocartella-row').hide();
                        // Genera HTML per i file trovati (solo file, senza cartelle)
                        let htmlContent = '';
                        
                        if (files.length === 0) {
                            htmlContent = '<tr><td colspan="6" class="text-center text-muted">Nessun file trovato con i criteri di ricerca</td></tr>';
                        } else {
                            files.forEach(function(file) {
                                const tipoFile = iconeFile[file.ext] || 'text';
                                const isImage = file.isImage;
                                
                                htmlContent += '<tr class="documento file-row documento-risultato-ricerca" style="background-color: rgb(238, 238, 238);">';
                                htmlContent += '<td class="documentoNome bg-transparent"><div class="d-flex justify-content-start align-items-center">';
                                
                                const fileUrlEscaped = escapeHtml(file.url);
                                const fileNameEscaped = escapeHtml(file.name);
                                
                                if (!isImage || file.ext === "pdf") {
                                    htmlContent += '<div class="ratio ratio-1x1 me-3 bg-secondary" style="width:80px; height:80px;"></div>';
                                } else {
                                    htmlContent += '<div class="ratio ratio-1x1 overflow-hidden me-3" style="width:80px; height:80px;">';
                                    htmlContent += '<a href="' + fileUrlEscaped + '" target="_blank" data-lightbox="image-s3" title="' + fileNameEscaped + '">';
                                    htmlContent += '<img src="' + fileUrlEscaped + '" alt="' + fileNameEscaped + '" class="object-fit-cover w-100 h-100" data-image-error="true">';
                                    htmlContent += '</a></div>';
                                }
                                
                                htmlContent += fileNameEscaped;
                                htmlContent += '</div></td>';
                                htmlContent += '<td class="documentoPeso bg-transparent"><div class="d-flex justify-content-start align-items-center">' + file.size + ' kb</div></td>';
                                htmlContent += '<td class="documentoData bg-transparent"><div class="d-flex justify-content-start align-items-center">' + escapeHtml(file.date) + '</div></td>';
                                htmlContent += '<td class="documentoOra bg-transparent"><div class="d-flex justify-content-start align-items-center">' + escapeHtml(file.time) + '</div></td>';
                                htmlContent += '<td class="documentoCartella bg-transparent"><div class="d-flex justify-content-start align-items-center">' + escapeHtml(file.folder || '') + '</div></td>';
                                htmlContent += '<td class="documentoAzioni bg-transparent">';
                                htmlContent += '<div class="d-flex justify-content-start align-items-center">';
                                
                                const fileKeyEscaped = escapeHtml(file.key);
                                const fileNameEscapedAttr = file.name.replace(/"/g, '&quot;').replace(/'/g, "&#039;");
                                const folderEscapedAttr = (file.folder || '').replace(/"/g, '&quot;').replace(/'/g, "&#039;");
                                
                                if (!isImage || file.ext === "pdf") {
                                    htmlContent += '<button type="button" class="bottoncino-grigio" title="Anteprima non disponibile"><i class="ph ph-eye"></i></button>';
                                } else {
                                    htmlContent += '<a href="' + fileUrlEscaped + '" target="_blank" class="bottoncino-brand" data-lightbox="image-s3" title="Vedi anteprima"><i class="ph ph-eye"></i></a>';
                                }
                                
                                htmlContent += '<a href="' + fileUrlEscaped + '" download class="bottoncino-verde ms-3" title="Scarica file"><i class="ph ph-download-simple"></i></a>';
                                htmlContent += '<button type="button" class="bottoncino-brand ms-3" title="Sposta file" data-bs-toggle="modal" data-bs-target="#spostaFile" data-file-key="' + fileKeyEscaped + '" data-file-name="' + fileNameEscapedAttr + '" data-file-folder="' + folderEscapedAttr + '"><i class="ph ph-share"></i></button>';
                                htmlContent += '<button type="button" title="Elimina file" data-bs-toggle="modal" data-bs-target="#eliminaFile" class="bottoncino-rosso ms-3" data-file-key="' + fileKeyEscaped + '" data-file-name="' + fileNameEscapedAttr + '"><i class="ph ph-trash"></i></button>';
                                htmlContent += '</div></td>';
                                htmlContent += '</tr>';
                            });
                        }
                        
                        // Sostituisci il contenuto della tabella
                        $('#elencoFiles tbody').html(htmlContent);
                    } else {
                        alert('Errore durante la ricerca: ' + (response.data && response.data.message ? response.data.message : 'Errore sconosciuto'));
                        $('#searchLoaderS3').addClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    $('#searchLoaderS3').addClass('d-none');
                    let errorMsg = 'Errore durante la ricerca: ' + error;
                    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        errorMsg = xhr.responseJSON.data.message;
                    }
                    alert(errorMsg);
                }
            });
        }
        
        // Event handlers per i filtri con debounce
        $('[data-filter]').on('input change', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                eseguiRicercaS3();
            }, 500); // Attendi 500ms dopo l'ultimo input
        });
        
        // Funzione per ricaricare le cartelle dal server
        function reloadFoldersFromServer() {
            isResetting = true;
            $('#searchLoaderS3').removeClass('d-none');
            
            const formData = new FormData();
            formData.append('reload_folders_nonce', '<?php echo wp_create_nonce("reload_folders_action"); ?>');
            
            $.ajax({
                url: '<?php echo admin_url("admin-ajax.php"); ?>?action=crm_s3_reload_folders',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $('#searchLoaderS3').addClass('d-none');
                    
                    if (response.success && response.data) {
                        // Ricostruisci l'HTML dalla struttura dati
                        const html = rebuildTableHTML(response.data);
                        $('#elencoFiles tbody').html(html);
                        
                        // Assicurati che tutto sia nello stato iniziale (tutto chiuso)
                        setTimeout(function() {
                            $('.sottocartella-row').each(function() {
                                $(this).css('display', 'none');
                            });
                            $('.sottocartella-file-row').each(function() {
                                $(this).css('display', 'none');
                            });
                            $('.file-row').not('.sottocartella-file-row').each(function() {
                                $(this).css('display', 'none');
                            });
                            $('.cartella-principale .cartella-icon').css('transform', 'rotate(0deg)');
                            $('.cartella-principale').removeClass('cartella-open');
                            $('.sottocartella-row .sottocartella-icon').css('transform', 'rotate(0deg)');
                            $('.sottocartella-row').removeClass('sottocartella-open');
                            
                            isResetting = false;
                            isSearchActive = false;
                        }, 50);
                    } else {
                        alert('Errore durante il ripristino: ' + (response.data && response.data.message ? response.data.message : 'Errore sconosciuto'));
                        isResetting = false;
                        isSearchActive = false;
                    }
                },
                error: function(xhr, status, error) {
                    $('#searchLoaderS3').addClass('d-none');
                    alert('Errore durante il ripristino: ' + error);
                    isResetting = false;
                    isSearchActive = false;
                }
            });
        }
        
        // Reset filtri
        $('#resetFiltriS3').on('click', function() {
            $('#cercaFileNome').val('');
            $('#cercaFilePeso').val('');
            $('#cercaFileDal').val('');
            $('#cercaFileAl').val('');
            $('#cercaUserResp').val('');
            
            // Ricarica le cartelle dal server
            reloadFoldersFromServer();
        });
        
        // Gestione click sulle cartelle principali
        $(document).on('click', '.cartella-principale', function(e) {
            // Previeni il click se si sta facendo un reset o se si clicca su un link o un bottone
            if (isResetting || $(e.target).closest('a, button').length > 0) {
                return;
            }
            
            const cartellaSlug = $(this).data('cartella');
            const cartellaNome = $(this).data('cartella-nome');
            const icon = $(this).find('.cartella-icon');
            const isOpen = $(this).hasClass('cartella-open');
            
            if (isOpen) {
                // Chiudi la cartella: nascondi sottocartelle, file delle sottocartelle e file della cartella principale
                // Prima chiudi tutti i file delle sottocartelle aperte
                $('.sottocartella-row[data-cartella-padre="' + cartellaSlug + '"]').each(function() {
                    const sottocartellaSlug = $(this).data('cartella');
                    $('.sottocartella-file-row[data-cartella="' + sottocartellaSlug + '"]').slideUp(300);
                    $(this).find('.sottocartella-icon').css('transform', 'rotate(0deg)');
                    $(this).removeClass('sottocartella-open');
                });
                // Poi chiudi le righe delle sottocartelle
                $('.sottocartella-row[data-cartella-padre="' + cartellaSlug + '"]').slideUp(300);
                // Infine chiudi i file della cartella principale
                $('.file-row[data-cartella="' + cartellaSlug + '"]').not('.sottocartella-file-row').slideUp(300);
                icon.css('transform', 'rotate(0deg)');
                $(this).removeClass('cartella-open');
            } else {
                // Apri la cartella: mostra prima i file della cartella principale, poi le sottocartelle
                $('.file-row[data-cartella="' + cartellaSlug + '"]').not('.sottocartella-file-row').slideDown(300);
                $('.sottocartella-row[data-cartella-padre="' + cartellaSlug + '"]').slideDown(300);
                icon.css('transform', 'rotate(90deg)');
                $(this).addClass('cartella-open');
            }
        });
        
        // Gestione click sulle sottocartelle
        $(document).on('click', '.sottocartella-row', function(e) {
            // Previeni il click se si sta facendo un reset o se si clicca su un link o un bottone
            if (isResetting || $(e.target).closest('a, button').length > 0) {
                return;
            }
            
            const sottocartellaSlug = $(this).data('cartella');
            const icon = $(this).find('.sottocartella-icon');
            const fileRows = $('.sottocartella-file-row[data-cartella="' + sottocartellaSlug + '"]');
            const isOpen = $(this).hasClass('sottocartella-open');
            
            if (isOpen) {
                // Chiudi la sottocartella
                if (fileRows.length > 0) {
                    fileRows.slideUp(300);
                }
                icon.css('transform', 'rotate(0deg)');
                $(this).removeClass('sottocartella-open');
            } else {
                // Apri la sottocartella
                if (fileRows.length > 0) {
                    fileRows.slideDown(300);
                }
                icon.css('transform', 'rotate(90deg)');
                $(this).addClass('sottocartella-open');
            }
        });
        
        // Previeni la propagazione del click sui bottoni e link nei file
        $(document).on('click', '.file-row a, .file-row button, .sottocartella-row a, .sottocartella-row button', function(e) {
            e.stopPropagation();
        });
        
        // Gestione bottoni sposta/elimina per i file risultato della ricerca
        $(document).on('click', '.documento-risultato-ricerca button[data-file-key]', function() {
            const $btn = $(this);
            const fileKey = $btn.data('file-key');
            const fileName = $btn.data('file-name');
            const fileFolder = $btn.data('file-folder');
            
            if ($btn.hasClass('bottoncino-brand') && $btn.attr('title') === 'Sposta file') {
                // Bottone sposta file
                $('#spostaFileId').val(fileKey);
                $('#spostaFileName').text(fileName);
                $('#spostaFileCartellaCorrente').val(fileFolder || '');
            } else if ($btn.hasClass('bottoncino-rosso') && $btn.attr('title') === 'Elimina file') {
                // Bottone elimina file
                $('#eliminaFileId').val(fileKey);
                $('#fileDaEliminare').text(fileName);
            }
        });
        
        // Gestione errori immagini nei risultati della ricerca
        $(document).on('error', '.documento-risultato-ricerca img[data-image-error="true"]', function() {
            $(this).parent().parent().html('<div class="ratio ratio-1x1 me-3 bg-secondary" style="width:80px; height:80px;"></div>');
        });
    });
        // Gestione modale Rinomina Cartella
        // Usa sia show.bs.modal che shown.bs.modal per essere sicuri
        $('#rinominaCartella').on('show.bs.modal shown.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Bottone che ha attivato la modale
            
            // Recupera ID, nome e descrizione dai data attributes del bottone
            var cartellaID = button.attr('data-cartella-id') || button.data('cartella-id') || '';
            var cartellaNome = button.attr('data-cartella-nome') || button.data('cartella-nome') || '';
            var cartellaDescr = button.attr('data-cartella-descr') || button.data('cartella-descr') || '';
            
            console.log('Modale Rinomina Cartella - Bottone cliccato:', button);
            console.log('Modale Rinomina Cartella - cartellaID:', cartellaID);
            console.log('Modale Rinomina Cartella - cartellaNome:', cartellaNome);
            
            if (!cartellaID) {
                console.error('Errore: cartellaID non trovato!');
                return;
            }
            
            // Popola il campo ID (ID del post) - questo è importante per il submit
            $('#rinominaCartellaID').val(cartellaID);
            
            // Popola il campo nome con il nome corrente della cartella
            $('#rinominaCartellaNome').val(cartellaNome || '');
            
            // Popola il campo descrizione
            $('#rinominaCartellaDescr').val(cartellaDescr || '');
            
            console.log('Modale Rinomina Cartella - Campi popolati:');
            console.log('  ID:', $('#rinominaCartellaID').val());
            console.log('  Nome:', $('#rinominaCartellaNome').val());
            console.log('  Descrizione:', $('#rinominaCartellaDescr').val());
        });
        
        // Gestione submit form Rinomina Cartella
        $('form[name="rinominaCartellaForm"]').on('submit', function(e) {
            var cartellaID = $('#rinominaCartellaID').val();
            var cartellaNome = $('#rinominaCartellaNome').val();
            var cartellaDescr = $('#rinominaCartellaDescr').val();
            var formAction = $(this).attr('action');
            
            // Log sicuro per evitare errori - logga i valori direttamente invece di un oggetto
            console.log('Form Rinomina Cartella inviato:');
            console.log('  ID:', cartellaID);
            console.log('  Nome:', cartellaNome);
            console.log('  Descrizione:', cartellaDescr);
            console.log('  Action:', formAction);
            
            // Verifica che i campi obbligatori siano compilati
            if (!cartellaID || !cartellaNome) {
                e.preventDefault();
                alert('Errore: Nome cartella obbligatorio');
                return false;
            }
            
            // Verifica che l'action sia corretto
            if (!formAction || formAction.indexOf('modifica-cartella-s3') === -1) {
                console.error('Errore: Action del form non corretto:', formAction);
                e.preventDefault();
                alert('Errore: URL di destinazione non valido');
                return false;
            }
            
            // Mostra loader e disabilita bottoni
            $('#rinominaCartellaBtn').addClass('d-none');
            $('#rinominaCartellaLoader').removeClass('d-none');
            $('#rinominaCartellaAnnulla').prop('disabled', true);
            
            // Il form viene inviato normalmente
            return true;
        });
        
        // Reset loader quando si apre la modale
        $('#rinominaCartella').on('show.bs.modal', function() {
            $('#rinominaCartellaBtn').removeClass('d-none');
            $('#rinominaCartellaLoader').addClass('d-none');
            $('#rinominaCartellaAnnulla').prop('disabled', false);
        });
    </script>

<?php } else {
    get_template_part('pagina-riservata');
} ?>

<?php get_footer('vuoto');?>

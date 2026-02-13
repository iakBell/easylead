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
    
    // Recupera cartelle e file direttamente da S3
    $folders = $s3->listFolders();
    $NOcart = (count($folders) == 0) ? 1 : 0;
    $cartTitArray = [];
    $cartNumFileArray = [];
    $cartelleFiles = []; // Array per memorizzare i file di ogni cartella
    
    // Debug: verifica se le cartelle vengono trovate
    if (defined('WP_DEBUG') && WP_DEBUG || (defined('S3_DEBUG') && S3_DEBUG)) {
        error_log('S3 Drive elenco-drive-s3.php: listFolders() returned ' . count($folders) . ' folders');
        if (count($folders) > 0) {
            error_log('S3 Drive elenco-drive-s3.php: Folder names: ' . implode(', ', array_keys($folders)));
            foreach ($folders as $folderName => $folderData) {
                error_log('S3 Drive elenco-drive-s3.php: Folder "' . $folderName . '" has ' . count($folderData['files']) . ' files');
            }
        } else {
            error_log('S3 Drive elenco-drive-s3.php: No folders found!');
        }
    }
    
    // Organizza i dati delle cartelle
    foreach ($folders as $folderName => $folderData) {
        $cartTitArray[] = $folderName ? $folderName : 'Root';
        $numFile = count($folderData['files']);
        $cartNumFileArray[] = $numFile;
        $cartelleFiles[] = $folderData['files'];
    }
    $totCart = count($cartTitArray);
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
                    <button type="button" class='ms-3 bottoncino-brand' onclick="jQuery('#cartelle').toggle()">
                        <i class='ph ph-folder-open'></i>
                    </button>
                </div>
                <div class="col-12 order-3">
                    <h4>Elenco file su Object Storage</h4>
                </div>
                <div class="col-12 order-5">
                    <div class="table-responsive">
                        <table id="elencoFiles" class="table">
                            <thead>
                                <tr id='elenco_cartella'>
                                    <th scope="col">Anteprima</th>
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
                                    // Itera attraverso le cartelle
                                    for ($c = 0; $c < $totCart; $c++) {
                                        $cartellaNome = $cartTitArray[$c];
                                        $files = $cartelleFiles[$c];
                                        
                                        // Mostra i file di questa cartella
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
                                            if ($tipoFileExt) {
                                                $mimeTypes = [
                                                    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
                                                    'gif' => 'image/gif', 'webp' => 'image/webp',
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
                                                $isImage = strpos($fileMime, 'image/') === 0;
                                            }
                                            ?>
                                            <tr class="documento">
                                                <td>
                                                    <?php if (!$isImage || $tipoFileExt == "pdf") { ?>
                                                        <p style='width:80px' class='text-uppercase text-center font-12 bg-light py-4 mb-0'>
                                                            <i class='ph ph-file-<?php echo $tipoFile; ?> font-30 testo-brand'></i>
                                                        </p>
                                                    <?php } else { ?>
                                                        <div class='ratio ratio-1x1 overflow-hidden' style='width:80px'>
                                                            <a href='<?php echo esc_url($fileUrl); ?>' target='_blank' data-lightbox='image-s3'>
                                                                <img src='<?php echo esc_url($fileUrl); ?>' class='object-fit-cover'>
                                                            </a>
                                                        </div>
                                                    <?php } ?>
                                                </td>
                                                <td class="documentoNome"><?php echo esc_html($fileName); ?></td>
                                                <td class="documentoPeso"><?php echo $pesoFileKb; ?> kb</td>
                                                <td class="documentoData"><?php echo $fileDate; ?></td>
                                                <td><?php echo $fileTime; ?></td>
                                                <td class="documentoCartella"><?php echo esc_html($cartellaNome); ?></td>
                                                <td>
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
                                    
                                    // Se non ci sono file in nessuna cartella
                                    $totalFiles = 0;
                                    foreach ($cartNumFileArray as $num) {
                                        $totalFiles += $num;
                                    }
                                    if ($totalFiles == 0) {
                                        echo "<tr><td colspan='7' class='text-center'><em>Nessun file caricato. Usa il pulsante <i class='ph ph-file-plus'></i> per caricare un file.</em></td></tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>Per iniziare, crea una cartella</td></tr>";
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
                        if ($NOcart == 0) {
                            for ($c = 0; $c < $totCart; $c++) {
                                $numFile = $cartNumFileArray[$c];
                                $cartellaNome = $cartTitArray[$c];
                                $pueliminare = ($numFile == 0);
                                ?>
                                <div class='col-12 col-md-3 mb-4 position-relative'>
                                    <div style='height:10px;top: -9px;left: 0px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div>
                                    <div class='border p-2 bg-light d-flex justify-content-center align-items-start flex-column me-3' style='height:140px;border-radius:0 8px 0 0'>
                                        <p class='font-12 mb-0'>
                                            <span class='font-14 text-black'><?php echo esc_html($cartellaNome); ?></span><br>
                                            <em><?php echo $numFile; ?> file</em>
                                        </p>
                                        <div class='mt-auto d-flex justify-content-evenly align-items-center w-100'>
                                            <?php if ($pueliminare) { ?>
                                                <button type='button' data-bs-toggle='modal' data-bs-target='#eliminaCartella' class='bottoncino-rosso' 
                                                        onclick='jQuery("#eliminaCartellaID").val("<?php echo esc_js($cartellaNome); ?>");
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
                        <input name="cercaFileNome" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               onkeyup="cercaCerca(this,'.documento','.documentoNome')" placeholder="nome...">
                        <input name="cercaFilePeso" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               onkeyup="cercaCerca(this,'.documento','.documentoPeso')" placeholder="peso in kb...">
                        <div class="mb-3 mx-2">dal:</div>
                        <input name="cercaFileDal" id="cercaFileDal" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               onchange="cercaPerData('#cercaFileDal', '#cercaFileAl','.documento','.documentoData')">                    
                        <div class="mb-3 mx-2">al:</div>
                        <input name="cercaFileAl" id="cercaFileAl" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" 
                               onchange="cercaPerData('#cercaFileDal', '#cercaFileAl','.documento','.documentoData')">                    
                        <select name="cercaUserResp" class="form-select font-14 flex-fill ms-2 mb-3" 
                                onchange="cercaCerca(this,'.documento','.documentoCartella')">
                            <option value="">Scegli cartella...</option>
                            <?php
                            if ($NOcart == 0) {
                                for ($c = 0; $c < $totCart; $c++) {
                                    echo "<option value='" . esc_attr($cartTitArray[$c]) . "'>" . esc_html($cartTitArray[$c]) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php 
    // Includi le modali
    include(get_template_directory() . '/includes/modali-drive-s3.php');
    ?>

<?php } else {
    get_template_part('pagina-riservata');
} ?>

<?php get_footer('vuoto');?>

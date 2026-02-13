<?php
/*Template name: elenco file*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email; 
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    //indice icone per immagini senza anteprima
    $icone=array("-xls"=>"xls","-xls"=>"xlsx","-csv"=>"csv","-pdf"=>"pdf","-doc"=>"doc","-doc"=>"docx","-ppt"=>"ppt","-ppt"=>"pptx","-text"=>"rtf","-text"=>"txt","-text"=>"plain","-audio"=>"mp3","-video"=>"mpeg","-video"=>"quicktime","-video"=>"mp4");
    ?>
    
    <div class="wrap pt-0 pt-md-4 position-relative">
        <div class="position-absolute px-3 pb-2 text-center top-0 start-50 translate-middle-x"><button type="button" data-bs-toggle="modal" data-bs-target="#info" class="btn font-14 font-400 btn-comincia">Comincia da qui</button></div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3 order-1">
                    <h1 class="mb-0"><strong>Drive</strong></h1>
                    <button type="button" class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovoFile'><i class='ph ph-file-plus'></i></button>
                    <button type="button" class='ms-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCartella'><i class='ph ph-folder-plus'></i></button>
                    <button type="button" class='ms-3 bottoncino-brand'><i class='ph ph-folder-open' onclick="jQuery('#cartelle').toggle()"></i></button>
                </div>
                <div class="col-12 order-3">
                    <h4>Elenco file</h4>
                </div>
                <div class="col-12 order-5">
                    <div class="table-responsive">
                        <table class="table">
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
                                $NOcart=1;
                                $cartIDArray=[];
                                $cartTitArray=[];
                                $cartDescArray=[];
                                $cartNumFileArray=[];
                                $the_queryCartelle = new WP_Query( array( 'post_type' => 'folder', 'post_status' => 'publish') );
                                if ( $the_queryCartelle->have_posts() ) {
                                    $NOcart=0;
                                    while ( $the_queryCartelle->have_posts() ) {
                                        $the_queryCartelle->the_post();
                                        $cartellaId = get_the_ID();
                                        $cartellaTit = get_the_title();
                                        $cartellaDescrizione = get_the_excerpt();
                                        $cartIDArray[]=$cartellaId;
                                        $cartTitArray[]=$cartellaTit;
                                        $cartDescArray[]=$cartellaDescrizione;
                                        //INIZIO caricare i relativi file
                                        ?>
                                        <!--INIZIO ALLEGATI -->
                                        <?php $args = array(
                                            'post_type' => 'attachment',
                                            'numberposts' => -1,
                                            'post_status' => null,
                                            'post_parent' => $cartellaId,
                                            'orderby' => 'title',
                                            'order' => 'ASC'
                                        );
                                        $attachments = get_posts( $args );
                                        $numFileCart =0;
                                        if ( $attachments ) {
                                            foreach ( $attachments as $attachment ) {
                                                $numFileCart++;
                                                // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                                                // $foto= wp_get_attachment_image_src( $attachment->ID, 'full');
                                                $IDfile = $attachment->ID;
                                                $anteprimaIMG = wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                                                $anteprima = $attachment->guid;
                                                $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                                                // echo var_dump( $attachment);
                                                $dataOraFile = $attachment->post_date;
                                                $dataOraFileArray = explode(" ",$dataOraFile);
                                                $dataFile = $dataOraFileArray[0];
                                                $oraFile = $dataOraFileArray[1];
                                                $pesoFile = $attachment_metadata['filesize'];
                                                // $tipoFile = get_post_mime_type($IDfile);
                                                $nomeDelFile = $attachment->post_title;
                                                $nomeDelFileCompleto = home_url()."/wp-content/uploads/".$nomeDelFile;
                                                $scomponiNome = explode(".",$nomeDelFile);
                                                $scomponiNomeTot = count($scomponiNome);
                                                $tipoFileExt = $scomponiNome[$scomponiNomeTot-1];
                                                $tipoFile = array_search($tipoFileExt,$icone);
                                                $pesoFile = $pesoFile/1000;
                                                $pesoFile = number_format($pesoFile,0,"","");
                                                ?>
                                                <tr class="documento">
                                                    <td>
                                                        <?php
                                                        if (!$anteprimaIMG || $tipoFileExt=="pdf") {
                                                            echo "<p style='width:80px' class='text-uppercase text-center font-12 bg-light py-4 mb-0'><i class='ph ph-file$tipoFile font-30 testo-brand'></i></p>";
                                                        } else {
                                                            echo "<div class='ratio ratio-1x1 overflow-hidden' style='width:80px'><a href='".$nomeDelFileCompleto."' target='_blank' data-lightbox='image-1'><img src='$anteprima' class=''></a></div>";
                                                        } ?>
                                                    </td>
                                                    <td class="documentoNome"><?php echo $nomeDelFile;?></td>
                                                    <td class="documentoPeso"><?php echo $pesoFile;?> kb</td>
                                                    <td class="documentoData"><?php echo $dataFile;?></td>
                                                    <td><?php echo $oraFile;?></td>
                                                    <td class="documentoCartella"><?php echo $cartellaTit;?></td>
                                                    <td>
                                                        <div class="d-flex justify-content-start align-items-center">
                                                            <?php if (!$anteprimaIMG || $tipoFileExt=="pdf") { ?>
                                                                <button type="button" class="bottoncino-grigio" title="Anteprima non disponibile"><i class="ph ph-eye"></i></button>
                                                            <?php } else { 
                                                                $attachmentUrl = home_url().$attachment->post_title;
                                                                ?>
                                                                <a href="<?php echo $nomeDelFileCompleto;?>" target="_blank" class="bottoncino-brand" data-lightbox="image-1" title="Vedi anteprima"><i class="ph ph-eye"></i></a>
                                                            <?php } ?>
                                                            <a href="<?php echo $nomeDelFileCompleto;?>" download class="bottoncino-verde ms-3"><i class="ph ph-download-simple"></i></a>
                                                            <button type="button" title="elimina allegato" data-bs-toggle='modal' data-bs-target='#eliminaFile' class="bottoncino-rosso ms-3" onclick="jQuery('#formEliminaFile').prop('action','<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=elenco-file'),jQuery('#fileDaEliminare').text('<?php echo $attachment->post_title;?>')"><i class="ph ph-trash"></i></button>
                                                            <!-- <button type="button" title="elimina allegato" data-bs-toggle='modal' data-bs-target='#eliminaFile' class="bottoncino-rosso ms-3" onclick="fileDaEliminare(<?php //echo $IDfile;?>)"><i class="ph ph-trash"></i></button> -->
                                                                
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            $cartNumFileArray[]=$numFileCart;
                                            $numFileCart=0;
                                        } else {
                                            $cartNumFileArray[]=0;
                                        }
                                //FINE caricare i relativi file
                                    }
                                    $totCart= count($cartIDArray);
                                } else {
                                    $NOcart=1;
                                    echo "<tr><td colspan='7' class='text-center'>Per iniziare, crea una cartella</td></tr>";
                                }
                                wp_reset_postdata();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="cartelle" class="col-12 order-2 py-3 border-top border-bottom my-3 bg-white" style="display:none">
                    <h4 class="font-600 mb-3">Elenco cartelle</h4>
                    <div class="d-flex flex-wrap justify-content-start align-items-center">
                        <?php
                        for ($c=0;$c<$totCart;$c++) {
                            if ($cartNumFileArray[$c]==0) {
                                echo "<div class='col-12 col-md-3 mb-4 position-relative'>";
                                echo "<div style='height:10px;top: -9px;left: 0px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div>";
                                echo "<div class='border p-2 bg-light d-flex justify-content-center align-items-start flex-column me-3' style='height:140px;border-radius:0 8px 0 0'>";
                                echo "<p class='font-12 mb-0'><span class='font-14 text-black'>$cartTitArray[$c]</span><br><em>zero file</em><br>$cartDescArray[$c]</p>";
                                echo "<div class='mt-auto d-flex justify-content-evenly align-items-center w-100'>";
                                echo "<button type='button' data-bs-toggle='modal' data-bs-target='#modCartella' class='bottoncino-arancione' onclick='jQuery(\"#modCartellaNome\").val(\"$cartTitArray[$c]\");jQuery(\"#modCartellaDescr\").val(\"$cartDescArray[$c]\");jQuery(\"#modCartellaID\").val(\"$cartIDArray[$c]\")'><i class='ph-fill ph-pencil'></i></button>";
                                echo "<button type='button' data-bs-toggle='modal' data-bs-target='#eliminaCartella' class='bottoncino-rosso' onclick='jQuery(\"#eliminaCartellaID\").val(\"$cartIDArray[$c]\");jQuery(\"#eliminaCartellaNome\").text(\"$cartTitArray[$c]\")'><i class='ph ph-trash'></i></button>";
                                echo "</div>";
                                echo "</div>";
                                echo "</div>";
                            } else {
                                echo "<div class='col-12 col-md-3 mb-4 position-relative'>";
                                echo "<div style='height:10px;top: -9px;left: 0px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div>";
                                echo "<div class='border p-2 bg-light d-flex justify-content-center align-items-start flex-column me-3' style='height:140px;border-radius:0 8px 0 0'>";
                                echo "<p class='font-12'><span class='font-14 text-black'>$cartTitArray[$c]</span><br><em>$cartNumFileArray[$c] file</em><br>$cartDescArray[$c]</p>";
                                echo "<div class='mt-auto d-flex justify-content-evenly align-items-center w-100'>";
                                echo "<button type='button' data-bs-toggle='modal' data-bs-target='#modCartella' class='bottoncino-arancione' onclick='jQuery(\"#modCartellaNome\").val(\"$cartTitArray[$c]\");jQuery(\"#modCartellaDescr\").val(\"$cartDescArray[$c]\");jQuery(\"#modCartellaID\").val(\"$cartIDArray[$c]\")'><i class='ph-fill ph-pencil'></i></button>";
                                echo "</div>";
                                echo "</div>";
                                echo "</div>";
                            }
                        }
                        unset($c);
                        ?>
                        <div class='col-12 col-md-3 mb-3 border p-2 bg-light position-relative d-flex justify-content-center align-items-center' style='height:140px;border-radius:0 8px 0 0'><div style='height:10px;top: -10px;left: -1px;border-radius:0 16px 0 0' class='bg-light position-absolute w-25 z-1 me-3 border-top border-end border-start'></div><button type="button" class='bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCartella'><i class='ph ph-plus'></i></button></div>
                    </div>
                </div>
                <!-- INIZIO FILTRI -->
                <div class="col-12 order-4 mb-3">
                    <div class="d-flex align-items-center flex-wrap flex-md-nowrap">
                        <div class="mb-3 flex-fill flex-shrink-1"><i class="ph ph-magnifying-glass"></i></div>
                        <input name="cercaFileNome" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" onkeyup="cercaCerca(this,'.documento','.documentoNome')" placeholder="nome...">
                        <input name="cercaFilePeso" type="text" class="form-control ms-2 mb-3 font-14 flex-fill" onkeyup="cercaCerca(this,'.documento','.documentoPeso')" placeholder="peso in kb...">
                        <div class=" mb-3 mx-2">dal:</div>
                        <input name="cercaFileDal" id="cercaFileDal" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" onchange="cercaPerData('#cercaFileDal', '#cercaFileAl','.documento','.documentoData')">                    
                        <div class=" mb-3 mx-2">al:</div>
                        <input name="cercaFileAl" id="cercaFileAl" type="date" class="form-control ms-2 mb-3 font-14 flex-fill" onchange="cercaPerData('#cercaFileDal', '#cercaFileAl','.documento','.documentoData')">                    
                        <select name="cercaUserResp" class="form-select font-14 flex-fill ms-2 mb-3" onchange="cercaCerca(this,'.documento','.documentoCartella')">
                            <option value="">Scegli cartella...</option>
                            <?php
                            for ($c=0;$c<$totCart;$c++) {
                                echo "<option value='$cartTitArray[$c]'>$cartTitArray[$c]</option>";
                            } 
                            unset ($c);?>
                        </select>
                    </div>
                </div>
                <!-- FINE FILTRI -->
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovoFile" tabindex="-1" aria-labelledby="nuovoFileLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovoFileLabel">Carica file</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo home_url(); ?>/carica-file-cartella" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-center">
                    <div class="modal-body">
                        <?php wp_nonce_field('carica_file_action', 'carica_file_nonce'); ?>
                        <div class="mb-4">
                            <?php if ($NOcart==0) {
                                echo "<label for='cartellaID'>Scegli la cartella</label>";
                                echo "<select name='cartellaID' id='cartellaID' class='form-select'>";
                                for ($c=0;$c<$totCart;$c++) {
                                    echo "<option value='$cartIDArray[$c]'>$cartTitArray[$c]</option>";
                                }
                                unset($c);
                                echo "</select>";
                            } else {
                                echo "<p>Non ci sono cartelle. Per caricare i file devi crearne almeno una.</p>";
                            } ?>
                        </div>
                        <input type="file" name="profile_picture" class="form-control mb-4 me-4 p-4 rounded-3" onchange="verificaUploadFile()" style="border:4px dashed #dee2e6;" />
                        <div class="modal-footer">
                            <button type="button" class="btn btn-grigio me-4" data-bs-dismiss="modal">Annulla</button>
                            <button type="submit" name="submit" class="btn btn-verde d-none" id="btnCaricaAllegato" onclick="jQuery(this).addClass('d-none');jQuery('#gear').removeClass('d-none')">Carica</button>
                            <i id="gear" class="ph-fill ph-gear-six font-60 text-verde d-none"></i>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovaCartella" tabindex="-1" aria-labelledby="nuovaCartellaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaCartellaLabel">Crea nuova cartella</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-cartella">
                    <div class="modal-body">
                        <?php wp_nonce_field('nuova_cartella_action', 'nuova_cartella_nonce'); ?>
                        <div class="mb-4">
                            <label for="nuovaCartellaNome">Nome cartella</label>
                            <input type='text' name='nuovaCartellaNome' id='nuovaCartellaNome' class='form-control' >
                        </div>
                        <div class="mb-4">
                            <label for="nuovaCartellaDescr">Descrizione cartella</label>
                            <textarea name='nuovaCartellaDescr' id='nuovaCartellaDescr' class='form-control'></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-verde">Crea</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modCartella" tabindex="-1" aria-labelledby="modCartellaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="modCartellaLabel">Modifica cartella</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-cartella">
                    <div class="modal-body">
                        <?php wp_nonce_field('modifica_cartella_action', 'modifica_cartella_nonce'); ?>
                        <div class="mb-4">
                            <label for="modCartellaNome">Nome cartella</label>
                            <input type='text' name='modCartellaNome' id='modCartellaNome' class='form-control' value="">
                            <input type='text' name='modCartellaID' id='modCartellaID' class='form-control d-none' value="">
                        </div>
                        <div class="mb-4">
                            <label for="modCartellaDescr">Descrizione cartella</label>
                            <textarea name='modCartellaDescr' id='modCartellaDescr' class='form-control'></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-verde">Modifica</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eliminaCartella" tabindex="-1" aria-labelledby="eliminaCartellaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaCartellaLabel">Elimina cartella</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-cartella">
                    <div class="modal-body">
                        <?php wp_nonce_field('elimina_cartella_action', 'elimina_cartella_nonce'); ?>
                        <div class="mb-4">
                            <p class="">Sei sicuro di voler eliminare al cartella <span id="eliminaCartellaNome" class="text-black font-600"></span>?</p>
                            <input type='text' name='eliminaCartellaID' id='eliminaCartellaID' class='form-control d-none' >
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-rosso">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eliminaFile" tabindex="-1" aria-labelledby="eliminaFileLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaFileLabel">Elimina file</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEliminaFile" method="POST" action="<?php echo home_url(); ?>/cancella-file?IDfile=XXXXX&rdc=elenco-file">
                    <div class="modal-body">
                        <?php wp_nonce_field('cancella_file_action', 'cancella_file_nonce'); ?>
                        <label for="nuovaCartellaDescr">Sei sicuro di voler eliminare il file <span id="fileDaEliminare" class="text-black font-600"></span>?</label>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-rosso">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="info" tabindex="-1" aria-labelledby="infoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="infoLabel">Il Drive di EasyLead</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">    
                    <p class="font-14">Il <strong>Drive di EasyLead</strong> ti permette di archiviare file di vario tipo, in cartelle che tu stesso potrai creare.<br>
                    Per iniziare <strong>crea subito la prima cartella</strong>:</p>
                    <div class="d-flex justify-content-start align-items-center px-3 py-2 border border-3 mb-3 bg-light">
                        <i class="ph ph-folder-plus bottoncino-verde"></i>
                        <i class="ph ph-arrow-right px-4"></i>
                        <img src="/wp-content/uploads/modal-nuova-cartella.jpg" class="w-40 d-block" >
                    </div>
                    <p class="font-14">quindi <strong>carica il primo file</strong>:</p>
                    <div class="d-flex justify-content-start align-items-center px-4 py-3 border border-3 mb-3 bg-light">
                        <i class="ph ph-file-plus bottoncino-verde"></i>
                        <i class="ph ph-arrow-right px-4"></i>
                        <img src="/wp-content/uploads/modal-carica-file.jpg" class="w-40 d-block">
                    </div>
                    <p class="font-14">Il file appena caricato apparirà nella <strong>lista principale</strong>.<br>
                    Grazie alle azioni sarà possibile:<br>
                    - <i class="ph ph-eye testo-blu me-2 font-20"></i>vedere l'anteprima di un file (solo in caso di immagine di tipo JPG, PNG o simile)<br>
                    - <i class="ph ph-download testo-verde me-2 font-20"></i>scaricare un file<br>
                    - <i class="ph ph-trash testo-rosso me-2 font-20"></i>eliminare un file
                    </p>
                    <img src="/wp-content/uploads/elenco-file-ok.jpg" class="w-100 d-block my-3 px-5 py-2 border border-3 bg-light">
                    <p class="font-14">Quando ci saranno più file, potrai usare i <strong>filtri</strong> per cercarli.<br>
                    I filtri ti permettono di cercare per nome, per kb, per data o intervallo di date, e per cartella.</p>
                    <img src="/wp-content/uploads/filtri-file.jpg" class="w-100 d-block my-3 px-5 py-2 border border-3 bg-light">
                    <p class="font-14">Per <strong>gestire le cartelle</strong> apri il relativo riquadro e potrai:<br>
                    - modificare nome e descrizione di qualsiasi cartella<br>
                    - conoscere il numero di file che contiene ogni cartella<br>
                    - eliminare una cartella (se NON contiene file)<br>
                    - creare una nuova cartella</p>
                    <div class="d-flex justify-content-start align-items-center px-4 py-3 border border-3 mb-3 bg-light">
                        <i class="ph ph-folder-open bottoncino-brand"></i>
                        <i class="ph ph-arrow-right px-4"></i>
                        <img src="/wp-content/uploads/elenco-cartelle.jpg" class="w-60 d-block">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php } else { 
    get_template_part('pagina-riservata');
 } ?>

<?php get_footer('vuoto');?>
<?php
/*Template name: elenco chat*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $my_user_name = $current_user->display_name;
    $carica_contenuto_chat_nonce = wp_create_nonce('carica_contenuto_chat_nonce');
    $invia_messaggio_nonce = wp_create_nonce('invia_messaggio_nonce');
    $elimina_messaggio_nonce = wp_create_nonce('elimina_messaggio_nonce');
    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4" style="height: calc(100vh - 150px);">
        <div class="container-fluid h-100">
            <input type="hidden" id="carica-contenuto-chat-nonce" value="<?php echo esc_attr($carica_contenuto_chat_nonce); ?>">
            <input type="hidden" id="elimina-messaggio-nonce" value="<?php echo esc_attr($elimina_messaggio_nonce); ?>">
            <input type="hidden" id="my-user-id" value="<?php echo esc_attr($my_user_id); ?>">
            <input type="hidden" id="my-user-name" value="<?php echo esc_attr($my_user_name); ?>">
            <input type="hidden" id="chat-tipo" value="">
            <input type="hidden" id="chat-divieto-scrittura" value="">
            
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0 me-auto"><strong>CHAT</strong></h1>
                    <button class="bottoncino-brand d-lg-none ms-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasResponsive" aria-controls="offcanvasResponsive"><i class="ph-fill ph-chats"></i></button>
                        <button class='ms-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaChatSingola'><i class='ph ph-user'></i></button>
                        <button class='ms-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaChatGruppo'><i class='ph ph-users-four'></i></button>
                </div>
            </div>
            <div class="row h-100">
                <div class="d-none d-md-block col-md-3 h-100">
                    <div class="chat-singole-container position-relative h-100">
                        <div class="chat-singole mb-4 position-absolute top-0 start-0 w-100 h-100 overflow-auto">
                            <?php
                            $elencoUsersInChat = [];
                            $elencoBtsChat = [];
                                // $the_queryChat = new WP_Query( array( 'post_type' => 'chat', 'post_status' => 'publish', 'meta_query' => array( array( 'key' => 'chatTipo', 'value' => 's', 'compare' => '=' ), array( 'key' => 'chatPartecipanti', 'value' => $my_user_id, 'compare' => 'IN' ) ) ) );
                                $the_queryChat = new WP_Query( array( 'post_type' => 'chat', 'post_status' => 'publish','orderby' => 'modified') );
                                if ( $the_queryChat->have_posts() ) {
                                    while ( $the_queryChat->have_posts() ) {
                                        $the_queryChat->the_post();
                                        $chatPartecipanti = get_post_meta($post->ID, 'chatPartecipanti', true);
                                        $chatPartecipantiArray = explode(",",$chatPartecipanti);
                                        
                                        if (in_array($my_user_id, $chatPartecipantiArray)) {
                                            $chatId = get_the_ID();
                                            $chatTitolo = get_the_title();
                                            $chatTipo = get_post_meta($post->ID, 'chatTipo', true);
                                            $chatNotifichePartecipanti = get_post_meta($post->ID, 'chatNotifichePartecipanti', true);
                                            $chatNotifichePartecipantiArray = explode(",",$chatNotifichePartecipanti);
                                            $notifica = array_search($my_user_id,$chatPartecipantiArray);
                                            if ($notifica !== false) {
                                                $notifica = $chatNotifichePartecipantiArray[$notifica];
                                            }
                                            if ($notifica == "s") {
                                                $notifica = "<i class='ph-fill ph-bell text-rosso'></i>";
                                            } else {
                                                $notifica = "";
                                            }
                                            // echo $chatTipo;
                                            $chatAmministratori = get_post_meta($post->ID, 'chatAmministratori', true);
                                            $chatAmministratoriArray = explode(",",$chatAmministratori);
                                            if (in_array($my_user_id, $chatAmministratoriArray)) {
                                                $chatAmministratore = "s";
                                            } else {
                                                $chatAmministratore = "n";
                                            }
                                            $chatDivietoScrittura = get_post_meta($post->ID, 'chatDivietoScrittura', true);
                                            $chatDivietoScritturaArray = explode(",",$chatDivietoScrittura);
                                            if (in_array($my_user_id, $chatDivietoScritturaArray)) {
                                                $chatDivietoScrittura = "s";
                                            } else {
                                                $chatDivietoScrittura = "n";
                                            }
                                            $chatGruppi = get_post_meta($post->ID, 'chatGruppi', true);
                                            $chatGruppiArray = explode(",",$chatGruppi);
                                            $chatCreatore = get_post_meta($post->ID, 'chatCreatore', true);
                                            if ($chatCreatore == $my_user_id) {
                                                $chatCreatore = "s";
                                            } else {
                                                $chatCreatore = "n";
                                            }
                                            foreach ($chatPartecipantiArray as $partecipante) {
                                                $elencoUsersInChat[] = $partecipante;
                                            }
                                            $chatDataModifica = get_post_meta($post->ID, 'chatDataModifica', true);
                                            if ($chatTipo == "s") {
                                                $chatPartecipantiArray = array_values(array_filter(array_map('trim', $chatPartecipantiArray), 'strlen'));
                                                $chatPartecipantiArray = array_values(array_diff($chatPartecipantiArray, array((string) $my_user_id)));
                                                $nomeCaht = '';
                                                if (!empty($chatPartecipantiArray)) {
                                                    $altroPartecipanteID = intval($chatPartecipantiArray[0]);
                                                    $altroPartecipante = get_user_by('id', $altroPartecipanteID);
                                                    if ($altroPartecipante) {
                                                        $nomeCaht = $altroPartecipante->display_name;
                                                    }
                                                }
                                                echo "<button type='button' onclick='caricaContanutoChat($post->ID,\"$chatAmministratore\",\"$chatDivietoScrittura\",\"$chatCreatore\",this,\"$my_user_id\",\"$my_user_name\")' class='bottoneChat btn-chat d-flex justify-content-between align-items-center'><i class='ph-fill ph-user me-2'></i><span>$nomeCaht</span> <span class='font-12 ms-auto'><em>$chatDataModifica</em></span>$notifica</button>";
                                                $elencoBtsChat[] = "<button type='button' onclick='caricaContanutoChat($post->ID,\"$chatAmministratore\",\"$chatDivietoScrittura\",\"$chatCreatore\",this,\"$my_user_id\",\"$my_user_name\")' class='bottoneChat btn-chat d-flex justify-content-between align-items-center'><i class='ph-fill ph-user me-2'></i><span>$nomeCaht</span> <span class='font-12 ms-auto'><em>$chatDataModifica</em></span>$notifica</button>";
                                            } else {
                                                echo "<button type='button' onclick='caricaContanutoChat($post->ID,\"$chatAmministratore\",\"$chatDivietoScrittura\",\"$chatCreatore\",this,\"$my_user_id\",\"$my_user_name\")' class='bottoneChat btn-chat chatGruppo d-flex justify-content-between align-items-center'><i class='ph-fill ph-users-four me-2'></i><span>$chatTitolo</span> <span class='font-12 ms-auto'><em>$chatDataModifica</em></span>$notifica</button>";
                                                $elencoBtsChat[] = "<button type='button' onclick='caricaContanutoChat($post->ID,\"$chatAmministratore\",\"$chatDivietoScrittura\",\"$chatCreatore\",this,\"$my_user_id\",\"$my_user_name\")' class='bottoneChat btn-chat chatGruppo d-flex justify-content-between align-items-center'><i class='ph-fill ph-users-four me-2'></i><span>$chatTitolo</span> <span class='font-12 ms-auto'><em>$chatDataModifica</em></span>$notifica</button>";
                                            }
                                        }
                                    }
                                } else {
                                    echo "<p class='mb-5'><em>Non ci sono chat</em></p>";
                                }
                                wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- OFFCANVAS -->
                <div class="offcanvas offcanvas-sm offcanvas-start d-flex d-md-none" tabindex="-1" id="offcanvasResponsive" aria-labelledby="offcanvasResponsiveLabel">
                    <div class="offcanvas-header justify-content-end p-2">
                        <p class="offcanvas-title me-auto mb-0" id="offcanvasResponsiveLabel">Scegli la chat</p>
                        <button type="button" class="bottoncino-rosso" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasResponsive" aria-label="Close"><i class="ph ph-x"></i></button>
                    </div>
                    <div class="offcanvas-body p-0">
                        <?php foreach ($elencoBtsChat as $btChat) { ?>
                            <?php echo $btChat; ?>
                        <?php } ?>
                    </div>
                </div>
                <!-- FINE OFFCANVAS -->
                <div class="col-12 col-md-9"> 
                    <div class="area-chat bg-white p-0 pt-4 p-md-4 d-flex flex-column position-relative rounded-2">
                        <button id="btnModificaChat" type="button" class="bottoncino-arancione position-absolute top-0 end-0 me-3 mt-3 d-none" title="Modifica chat" data-bs-toggle="modal" data-bs-target="#modificaChatGruppo"><i class="ph-fill ph-gear-six"></i></button>
                        <?php //if ($chatTipo == "g") { ?>
                        <div class="d-flex w-90 justify-content-start align-items-baseline">
                        <p id="titoloChat" class="text-black font-600 text-nowrap me-2"></p>
                        <p id="nomiPartecipantiChat" class=" overflow-hidden text-truncate font-12"></p>
                        </div>
                        <?php //} ?>
                        <div id="contenutoChat" class="mb-1 pt-4 overflow-hidden rounded-2">
                            <p class="ps-3"><em>Seleziona una chat</em></p>
                        </div>
                        <div class="w-100 d-flex justify-content-between align-items-center sticky-bottom bg-white border-5 border-white border-top d-none position-relativeNO" id="formNuovoMessaggio">
                            <button id="btnInfoMarkdown" data-bs-toggle="modal" data-bs-target="#infoMarkdown" type="button" style="top: 0px;right: 52px;" class="btn-trasp btnChatSettings position-absolute"><i class="ph-fill ph-info text-grigio"></i></button>
                            <input type="hidden" id="invia-messaggio-nonce" value="<?php echo esc_attr($invia_messaggio_nonce); ?>">
                            <textarea name="nuovoMessaggio" id="nuovoMessaggio" class="form-control font-14" placeholder="Scrivi un messaggio..."></textarea>
                            <button id="btnInviaMessaggio" type="button" class="bottoncino-verde ms-3"><i class="ph ph-paper-plane-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovaChatSingola" tabindex="-1" aria-labelledby="nuovaChatSingolaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaChatSingolaLabel">Nuova Chat Singola</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-chat-singola">
                    <?php wp_nonce_field('nuova_chat_singola_action', 'nuova_chat_singola_nonce'); ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nuovaChatSingolaPartecipante" class="form-label">Inizia una chat con...</label>
                            <select name="nuovaChatSingolaPartecipante" id="nuovaChatSingolaPartecipante" class="form-select" required>
                                <option value="">Scegli un utente...</option>
                                <?php
                                $users = get_users(array(
                                    'role__not_in' => array('administrator'),
                                    'exclude' => array_merge($elencoUsersInChat, array($my_user_id)),
                                    'orderby' => 'display_name',
                                    'order' => 'ASC'
                                ));
                                foreach ($users as $user) {
                                    $first_name = $user->first_name;
                                    $last_name = $user->last_name;
                                    $nome_completo = trim($first_name . ' ' . $last_name);
                                    // Se non ci sono nome e cognome, usa display_name
                                    if (empty($nome_completo)) {
                                        $nome_completo = $user->display_name;
                                    }
                                    echo '<option value="' . esc_attr($user->ID) . '">' . esc_html($nome_completo) . '</option>';
                                }
                                unset($user);
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-verde">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovaChatGruppo" tabindex="-1" aria-labelledby="nuovaChatGruppoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaChatGruppoLabel">Nuova Chat di Gruppo</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-chat-gruppo">
                    <?php wp_nonce_field('nuova_chat_gruppo_action', 'nuova_chat_gruppo_nonce'); ?>
                    <input type="hidden" name="nuovaChatTipo" class="form-control" value="g">
                    <input type="hidden" name="nuovaChatGruppoPartecipanti" id="nuovaChatGruppoPartecipanti" class="form-control" value="">
                    <input type="hidden" name="nuovaChatGruppoAmministratori" id="nuovaChatGruppoAmministratori" class="form-control" value="">
                    <input type="hidden" name="nuovaChatGruppoDivietoScrittura" id="nuovaChatGruppoDivietoScrittura" class="form-control" value="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-12">
                                <p class="mb-2">Titolo della chat</p>
                                <input type="text" name="nuovaChatGruppoTitolo" id="nuovaChatGruppoTitolo" class="form-control" value="" required>
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <p class="mb-2">Elenco partecipanti</p>
                                <div id="elencoChatGruppoPartecipanti" class="bg-white rounded-2 border p-3">

                                </div>
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <label for="nuovaChatGruppoPartecipantiSel" class="form-label">Aggiungi utenti a questa chat</label>
                            <select name="nuovaChatGruppoPartecipantiSel" id="nuovaChatGruppoPartecipantiSel" class="form-select" onchange="aggiungiItemAElenco('nuovaChatGruppoPartecipantiSel', 'elencoChatGruppoPartecipanti','nuovaChatGruppoPartecipanti','nuovo')">
                                <option value="">Aggiungi un utente...</option>
                                <?php
                                $users = get_users(array(
                                    'role__not_in' => array('administrator'),
                                    'exclude' => array($my_user_id),
                                    'orderby' => 'display_name',
                                    'order' => 'ASC'
                                ));
                                foreach ($users as $user) {
                                    $first_name = $user->first_name;
                                    $last_name = $user->last_name;
                                    $nome_completo = trim($first_name . ' ' . $last_name);
                                    // Se non ci sono nome e cognome, usa display_name
                                    if (empty($nome_completo)) {
                                        $nome_completo = $user->display_name;
                                    }
                                    echo '<option value="' . esc_attr($user->ID) . '">' . esc_html($nome_completo) . '</option>';
                                }
                                unset($user);
                                ?>
                            </select>    
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-verde">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modificaChatGruppo" tabindex="-1" aria-labelledby="modificaChatGruppoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="modificaChatGruppoLabel">Modifica Chat di Gruppo</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-chat-gruppo">
                    <?php wp_nonce_field('modifica_chat_gruppo_action', 'modifica_chat_gruppo_nonce'); ?>
                    <input type="hidden" name="modificaChatTipo" class="form-control" value="g">
                    <input type="hidden" name="modificaChatcreatore" id="modificaChatcreatore" class="form-control" value="">
                    <input type="hidden" name="modificaChatGruppoId" id="modificaChatGruppoId" class="form-control" value="">
                    <input type="hidden" name="modificaChatGruppoPartecipanti" id="modificaChatGruppoPartecipanti" class="form-control" value="">
                    <input type="hidden" name="modificaChatGruppoNotifichePartecipanti" id="modificaChatGruppoNotifichePartecipanti" class="form-control" value="">
                    <input type="hidden" name="modificaChatGruppoAmministratori" id="modificaChatGruppoAmministratori" class="form-control" value="">
                    <input type="hidden" name="modificaChatGruppoDivietoScrittura" id="modificaChatGruppoDivietoScrittura" class="form-control" value="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-12">
                                <p class="mb-2">Titolo della chat</p>
                                <input type="text" name="modificaChatGruppoTitolo" id="modificaChatGruppoTitolo" class="form-control" value="" required>
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <p class="mb-2">Elenco partecipanti</p>
                                <div id="elencoModificaChatGruppoPartecipanti" class="bg-white rounded-2 border p-3">

                                </div>
                            </div>
                            <div class="mb-3 col-12 col-md-6">
                                <label for="modificaChatGruppoPartecipantiSel" class="form-label">Aggiungi utenti a questa chat</label>
                            <select name="modificaChatGruppoPartecipantiSel" id="modificaChatGruppoPartecipantiSel" class="form-select" onchange="aggiungiItemAElenco('modificaChatGruppoPartecipantiSel', 'elencoModificaChatGruppoPartecipanti','modificaChatGruppoPartecipanti','modifica')">
                                <option value="">Aggiungi un utente...</option>
                                <?php
                                $users = get_users(array(
                                    'role__not_in' => array('administrator'),
                                    // 'exclude' => array($my_user_id),
                                    'orderby' => 'display_name',
                                    'order' => 'ASC'
                                ));
                                foreach ($users as $user) {
                                    $first_name = $user->first_name;
                                    $last_name = $user->last_name;
                                    $nome_completo = trim($first_name . ' ' . $last_name);
                                    // Se non ci sono nome e cognome, usa display_name
                                    if (empty($nome_completo)) {
                                        $nome_completo = $user->display_name;
                                    }
                                    echo '<option value="' . esc_attr($user->ID) . '">' . esc_html($nome_completo) . '</option>';
                                }
                                unset($user);
                                ?>
                            </select>    
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-verde">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="messaggioSettings" tabindex="-1" aria-labelledby="messaggioSettingsLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-none">
                    <h3 class="" id="messaggioSettingsLabel">Impostazioni Messaggio</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/aggiorna-messaggi-chat">
                    <?php wp_nonce_field('aggiorna_messaggi_chat_action', 'aggiorna_messaggi_chat_nonce'); ?>
                    <div class="modal-body">
                        <input type="hidden" name="numMessaggio" id="numMessaggio" class="form-control" value="" required>
                        <input type="hidden" name="numChatMessaggio" id="numChatMessaggio" class="form-control" value="" required>
                        <div id="bottoniMessaggioSettings" class="d-flex justify-content-center align-items-center mb-3">
                            <button id="btnRispondiMessaggio" type="button" class="bottoncino-arancione mx-3" title="Rispondi al messaggio"><i class="ph-fill ph-arrow-bend-up-left"></i></button>
                            <button id="btnModificaMessaggio" type="button" class="bottoncino-verde mx-3" title="Modifica messaggio" onclick="jQuery('#modificaMessaggio').removeClass('d-none'); jQuery('#bottoniMessaggioSettings').addClass('d-none');jQuery('#btnRegistraModificaMessaggio').removeClass('d-none');"><i class="ph ph-pencil"></i></button>
                            <button id="btnEliminaMessaggio" type="button" class="bottoncino-rosso mx-3" title="Elimina messaggio"><i class="ph ph-trash"></i></button>
                            <button id="btnInoltraMessaggio" type="button" class="bottoncino-brand mx-3" title="Inoltra messaggio" onclick="inoltraMessaggio()"><i class="ph-fill ph-arrow-bend-up-right"></i></button>
                        </div>
                        <p id="bannerMessaggioRispondi" class="font-14 d-none"><em>Rispondi a:</em> <span id="testoMessaggioRispondi" class="text-black"></span></p>
                        <textarea name="modificaMessaggio" id="modificaMessaggio" class="form-control font-14 d-none" rows="3"></textarea>
                        <div class="d-none" id="listaChatInoltro">
                            <div class="bg-light p-3 rounded mb-2" id="chatCopiaInoltraMessaggio"></div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="bottoncino-grigio position-absolute top-0 start-100 translate-middle" data-bs-dismiss="modal"><i class="ph ph-x"></i></button>
                        <button type="button" class="btn btn-verde d-none" id="btnRegistraModificaMessaggio">Applica modifica</button>
                        <button type="button" class="btn btn-verde d-none" id="btnRegistraRispondiMessaggio">Rispondi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="infoMarkdown" tabindex="-1" aria-labelledby="infoMarkdownLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="infoMarkdownLabel">Guida alla formattazione dei messaggi</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Puoi formattare il testo dei tuoi messaggi in modo veloce e intuitivo, seguendo queste regole:</p>
                    
                    <div class="bg-light p-3 rounded mb-2">
                        <p class="mb-1"><strong>Grassetto:</strong></p>
                        <p class="mb-1">*testo in grassetto* -> <strong>testo in grassetto</strong></p>
                    </div>
                    <div class="bg-light p-3 rounded mb-2">
                        <p class="mb-1"><strong>Corsivo:</strong></p>
                        <p class="mb-1">_testo in corsivo_ -> <em>testo in corsivo</em></p>
                    </div>

                    <div class="bg-light p-3 rounded mb-2">
                        <p class="mb-1"><strong>Elenco puntato:</strong></p>
                        <p class="mb-1">- Elemento A<br>- Elemento B<br>- Elemento C</p>
                        <p class="mb-1 text-muted small">diventa</p>
                        <p class="mb-1"><ul><li>Elemento A</li><li>Elemento B</li><li>Elemento C</li></ul></p>
                    </div>
                    <div class="bg-light p-3 rounded mb-2">
                        <p class="mb-1"><strong>Elenco numerato:</strong></p>
                        <p class="mb-1">1. Primo elemento<br>2. Secondo elemento<br>3. Terzo elemento</p>
                        <p class="mb-1 text-muted small">diventa</p>
                        <p class="mb-1"><ol><li>Primo elemento</li><li>Secondo elemento</li><li>Terzo elemento</li></ol></p>
                    </div>

            </div>
        </div>
    </div>

    <?php 
} else { 
    get_template_part('pagina-riservata');
} ?>

<script>
jQuery(function ($) {
    // Event listener per il bottone .btnChatSettings
    // Usa event delegation per gestire i click sui bottoni aggiunti dinamicamente
        $(document).on('click', '#contenutoChat > .messaggio .btnChatSettings', function(e) {
        e.preventDefault();
        // Trova il messaggio padre
        const $messaggio = $(this).closest('.messaggio');
        // Verifica se il messaggio ha la classe .tuo
        const haClasseTuo = $messaggio.hasClass('tuo');
        // Leggi l'id del messaggio direttamente dall'attributo id
        const messaggioId = $messaggio.attr('id');
        if (!messaggioId) {
            console.error('Messaggio senza id');
            alert('Errore: Messaggio senza identificativo');
            return;
        }
        // Inserisci l'id del messaggio nell'input
        $('#numMessaggio').val(messaggioId);
        // Recupera l'id della chat dall'input numChatMessaggio
        const chatID = $('#numChatMessaggio').val();
        // Recupera l'ID utente corrente
        const autore = $('#my-user-id').val();
        // Recupera nomeAutore e chatTipo
        const nomeAutore = $('#my-user-name').val();
        const chatTipo = $('#chat-tipo').val();
        // Recupera il permesso di scrittura della chat
        const chatDivietoScrittura = $('#chat-divieto-scrittura').val();
        // Verifica se l'utente ha permessi di scrittura (divScr == "n" significa che può scrivere)
        const haPermessiScrittura = chatDivietoScrittura !== "s";
        // Recupera l'HTML dello span .msgContenuto del messaggio e convertilo in markdown
        const $msgContenuto = $messaggio.find('.msgContenuto');
        const htmlContenuto = $msgContenuto.length > 0 ? $msgContenuto.html() : '';
        const markdownContenuto = daHtmlaMarkdown(htmlContenuto);
        $('#modificaMessaggio').val(markdownContenuto);
        // Assegna l'attributo onclick al button btnEliminaMessaggio
        $('#btnEliminaMessaggio').attr('onclick', 'eliminaMessaggio(' + chatID + ', "' + messaggioId + '", ' + autore + ')');
        $('#btnRegistraModificaMessaggio').attr('onclick', 'modificaMessaggioChat(' + chatID + ', "' + messaggioId + '", ' + autore +')');
        $('#btnRispondiMessaggio').attr('onclick', 'rispondiMessaggio("' + messaggioId + '")');
        $('#btnRegistraRispondiMessaggio').attr('onclick', 'registraRispondiMessaggio()');
        // Gestisci la visibilità dei bottoni in base alla classe .tuo e ai permessi di scrittura
        if (haClasseTuo) {
            // Se ha la classe .tuo, rimuovi d-none da btnModificaMessaggio e btnEliminaMessaggio
            jQuery('#bottoniMessaggioSettings').removeClass('d-none');
            $('#btnModificaMessaggio').removeClass('d-none');
            $('#btnEliminaMessaggio').removeClass('d-none');
            $('#btnRispondiMessaggio').removeClass('d-none');
            $('#btnInoltraMessaggio').removeClass('d-none');
            jQuery('#modificaMessaggio').addClass('d-none');
            jQuery('#btnRegistraModificaMessaggio').addClass('d-none');
            jQuery('#btnRegistraRispondiMessaggio').addClass('d-none');
            jQuery('#bannerMessaggioRispondi').addClass('d-none');
        } else {
            // Se non ha la classe .tuo, aggiungi d-none a btnModificaMessaggio e btnEliminaMessaggio
            $('#btnModificaMessaggio').addClass('d-none');
            $('#btnEliminaMessaggio').addClass('d-none');
            jQuery('#modificaMessaggio').addClass('d-none');
            // Verifica i permessi di scrittura: se non ha permessi, nascondi "Rispondi" ma mostra "Inoltra"
            if (haPermessiScrittura) {
                $('#btnRispondiMessaggio').removeClass('d-none');
            } else {
                $('#btnRispondiMessaggio').addClass('d-none');
            }
            $('#btnInoltraMessaggio').removeClass('d-none');
            jQuery('#bottoniMessaggioSettings').removeClass('d-none');
            jQuery('#btnRegistraModificaMessaggio').addClass('d-none');
            jQuery('#btnRegistraRispondiMessaggio').addClass('d-none');
            jQuery('#bannerMessaggioRispondi').addClass('d-none');
        }
        // Apri la modale
        const modalElement = document.getElementById('messaggioSettings');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    });
    
    // Event listener per quando la modale viene chiusa
    $('#messaggioSettings').on('hidden.bs.modal', function () {
        // Nascondi #listaChatInoltro quando la modale viene chiusa
        $('#listaChatInoltro').addClass('d-none');
    });
    
    // Event listener per i bottoni in #bottoniMessaggioSettings: nascondono #btnInoltraMessaggio quando cliccati
    $(document).on('click', '#bottoniMessaggioSettings > button', function() {
        $('#btnInoltraMessaggio').addClass('d-none');
    });
});
</script>

<?php get_footer('vuoto');?>
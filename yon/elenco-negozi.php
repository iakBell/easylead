<?php
/*Template name: negozi*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Negozi</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button type="button" class="ms-auto bottoncino-verde" title="Aggiungi nuovo negozio" data-bs-toggle="modal" data-bs-target="#negozioNuovo"><i class="ph ph-plus"></i></button>
                <?php } ?>
            </div>
            <div id="filtraContatti" class="col-12 d-flex justify-content-start align-items-center mb-3 flex-wrap">
                <i class="ph-bold ph-magnifying-glass font-20 me-3"></i>
                <input onkeyup="cercaCerca(this,'.rowNegozio','.negozioNome')" name="cercaNegozioNome" class="form-control me-3" placeholder="nome negozio..." type="text" style="width:320px">
                <?php if ( $ruolo == "amministrazione" || $ruolo == "administrator" ) { ?>
                <select id="filtroAziendaNegozi" class="form-select me-3" style="width:220px" onchange="cercaCerca(this,'.rowNegozio','.datoAzienda')">
                    <option value="">Azienda...</option>
                    <?php
                    $the_query_emitt_f = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
                    if ( $the_query_emitt_f->have_posts() ) {
                        while ( $the_query_emitt_f->have_posts() ) {
                            $the_query_emitt_f->the_post();
                            $emitt_id_f = get_the_ID();
                            $emitt_nome_f = get_post_meta( $emitt_id_f, 'emittNome', true );
                            if ( $emitt_nome_f ) {
                                echo '<option value="' . esc_attr( $emitt_nome_f ) . '">' . esc_html( $emitt_nome_f ) . '</option>';
                            }
                        }
                        wp_reset_postdata();
                    }
                    ?>
                </select>
                <select id="filtroSalesmanagerNegozi" class="form-select me-3" style="width:220px" onchange="cercaCerca(this,'.rowNegozio','.datoSalesmanager')">
                    <option value="">Sales manager...</option>
                    <?php
                    $sm_users_f = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                    foreach ( $sm_users_f as $u_f ) {
                        echo '<option value="' . esc_attr( $u_f->display_name ) . '">' . esc_html( $u_f->display_name ) . '</option>';
                    }
                    ?>
                </select>
                <?php } ?>
            </div>
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table font-14">
                        <thead>
                            <tr id="elenco_negozi">
                                <td>NEGOZIO</td>
                                <td>TIPOLOGIA</td>
                                <td>AZIENDA</td>
                                <td>SALES MANAGER</td>
                                <td>AZIONI</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                            $the_queryNeg = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'orderby' => 'title', 'order' => 'ASC' ) );
                        } elseif ($ruolo == "salesmanager" || $ruolo == "storemanager") {
                            $the_queryNeg = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'meta_key' => 'negSalesmanagerRif', 'meta_value' => $my_user_id, 'orderby' => 'title', 'order' => 'ASC' ) );
                        } else {
                            $the_queryNeg = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'orderby' => 'title', 'order' => 'ASC' ) );
                        }
                        if ( $the_queryNeg->have_posts() ) {
                            while ( $the_queryNeg->have_posts() ) {
                                $the_queryNeg->the_post();
                                $negozioId = get_the_ID();
                                $negozioTitolo = get_the_title();
                                $negAziendaRif = get_post_meta( $post->ID, 'negAziendaRif', true );
                                $negSalesmanagerRif = get_post_meta( $post->ID, 'negSalesmanagerRif', true );
                                $negIndirizzo = get_post_meta( $post->ID, 'negIndirizzo', true );
                                $negCap = get_post_meta( $post->ID, 'negCap', true );
                                $negComune = get_post_meta( $post->ID, 'negComune', true );
                                $negProvincia = get_post_meta( $post->ID, 'negProvincia', true );
                                $negTel = get_post_meta( $post->ID, 'negTel', true );
                                $negEmail = get_post_meta( $post->ID, 'negEmail', true );
                                $negWhatsapp = get_post_meta( $post->ID, 'negWhatsapp', true );
                                $negStoremanagerRif = get_post_meta( $post->ID, 'negStoremanagerRif', true );
                                $negAgentiRif = get_post_meta( $post->ID, 'negAgentiRif', true );
                                $negTipologia = get_post_meta( $post->ID, 'negTipologia', true );
                                if ( $negTipologia !== 'Negozio' && $negTipologia !== 'Dipartimento' ) {
                                    $negTipologia = 'Negozio';
                                }
                                $emittNome = '';
                                if ( $negAziendaRif ) {
                                    $emittNome = get_post_meta( (int) $negAziendaRif, 'emittNome', true );
                                    if ( ! $emittNome && get_post_status( (int) $negAziendaRif ) ) {
                                        $emittNome = get_the_title( (int) $negAziendaRif );
                                    }
                                }
                                $salesmanagerNome = '';
                                if ( $negSalesmanagerRif ) {
                                    $sm_user = get_user_by( 'id', (int) $negSalesmanagerRif );
                                    $salesmanagerNome = $sm_user ? $sm_user->display_name : '';
                                }
                                $emittNomeDisplay = $emittNome ? $emittNome : '—';
                                $salesmanagerNomeDisplay = $salesmanagerNome ? $salesmanagerNome : '—';
                                echo "<tr id='negozio_$negozioId' class='rowNegozio' data-negozio-id='" . esc_attr( $negozioId ) . "' data-titolo='" . esc_attr( $negozioTitolo ) . "' data-azienda-rif='" . esc_attr( $negAziendaRif ) . "' data-sm-rif='" . esc_attr( $negSalesmanagerRif ) . "' data-indirizzo='" . esc_attr( $negIndirizzo ) . "' data-cap='" . esc_attr( $negCap ) . "' data-comune='" . esc_attr( $negComune ) . "' data-provincia='" . esc_attr( $negProvincia ) . "' data-tel='" . esc_attr( $negTel ) . "' data-email='" . esc_attr( $negEmail ) . "' data-whatsapp='" . esc_attr( $negWhatsapp ) . "' data-storemanager-rif='" . esc_attr( $negStoremanagerRif ) . "' data-agenti-rif='" . esc_attr( $negAgentiRif ) . "' data-tipologia='" . esc_attr( $negTipologia ) . "'>";
                                echo "<td><span class='negozioNome font-700'>" . esc_html( $negozioTitolo ) . "</span></td>";
                                echo "<td><span class='datoTipologia'>" . esc_html( $negTipologia ) . "</span></td>";
                                echo "<td><span class='datoAzienda'>" . esc_html( $emittNomeDisplay ) . "</span></td>";
                                echo "<td><span class='datoSalesmanager'>" . esc_html( $salesmanagerNomeDisplay ) . "</span></td>";
                                echo "<td>";
                                echo "<div class='d-flex'>";
                                echo "<button type='button' title='Modifica negozio' class='bottoncino-arancione mx-2 btn-modifica-negozio' data-bs-toggle='modal' data-bs-target='#negozioModifica'><i class='ph ph-pencil'></i></button>";
                                echo "<form method='post' action='" . esc_url( home_url( '/elimina-negozio' ) ) . "' class='d-inline mx-2' onsubmit=\"return confirm('Spostare questo negozio in bozza?');\">";
                                wp_nonce_field( 'elimina_negozio_action', 'elimina_negozio_nonce' );
                                echo "<input type='hidden' name='negozio_id' value='" . esc_attr( $negozioId ) . "'>";
                                echo "<button type='submit' title='Metti negozio in bozza' class='bottoncino-rosso'><i class='ph ph-trash'></i></button>";
                                echo "</form>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            wp_reset_postdata();
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>Nessun negozio presente.</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="negozioNuovo" tabindex="-1" aria-labelledby="negozioNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="negozioNuovoLabel">Nuovo negozio</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?php echo esc_url( home_url( '/nuovo-negozio' ) ); ?>" name="formNuovoNegozio">
                <?php wp_nonce_field( 'nuovo_negozio_action', 'nuovonegozio_nonce' ); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="negozio_titolo" class="form-label">Nome negozio</label>
                        <input type="text" id="negozio_titolo" name="negozio_titolo" class="form-control" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negTipologia" class="form-label">Tipologia</label>
                        <select id="negozio_negTipologia" name="negozio_negTipologia" class="form-select">
                            <option value="Negozio">Negozio</option>
                            <option value="Dipartimento">Dipartimento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negAziendaRif" class="form-label">Azienda</label>
                        <select id="negozio_negAziendaRif" name="negozio_negAziendaRif" class="form-select">
                            <option value="">Nessuna</option>
                            <?php
                            $the_query_emitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
                            if ( $the_query_emitt->have_posts() ) {
                                while ( $the_query_emitt->have_posts() ) {
                                    $the_query_emitt->the_post();
                                    $emitt_id = get_the_ID();
                                    $emitt_nome = get_post_meta( $emitt_id, 'emittNome', true );
                                    echo '<option value="' . esc_attr( $emitt_id ) . '">' . esc_html( $emitt_nome ) . '</option>';
                                }
                                wp_reset_postdata();
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negSalesmanagerRif" class="form-label">Sales manager</label>
                        <select id="negozio_negSalesmanagerRif" name="negozio_negSalesmanagerRif" class="form-select">
                            <option value="">Nessuno</option>
                            <?php
                            $sm_users = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                            foreach ( $sm_users as $u ) {
                                echo '<option value="' . esc_attr( $u->ID ) . '">' . esc_html( $u->display_name ) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Store manager</label>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <p class="form-label text-muted small mb-2">Scegli uno Store manager e aggiungilo alla lista</p>
                                <div class="d-flex align-items-center gap-2">
                                    <select id="negozio_negStoremanagerRif_select" class="form-select flex-grow-1">
                                        <option value="">— Scegli —</option>
                                        <?php
                                        $stm_users = get_users( array( 'role' => 'storemanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                                        foreach ( $stm_users as $stm_u ) {
                                            echo '<option value="' . esc_attr( $stm_u->ID ) . '">' . esc_html( $stm_u->display_name ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <button type="button" class="bottoncino-arancione btn-aggiungi-storemanager-nuovo" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="bg-light p-3 border rounded">
                                    <div class="d-flex flex-wrap gap-2 align-items-center" id="negozio_negStoremanagerRif_chips"></div>
                                    <div id="negozio_negStoremanagerRif_hidden_container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Agenti</label>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <p class="form-label text-muted small mb-2">Scegli un Agente e aggiungilo alla lista</p>
                                <div class="d-flex align-items-center gap-2">
                                    <select id="negozio_negAgentiRif_select" class="form-select flex-grow-1">
                                        <option value="">— Scegli —</option>
                                        <?php
                                        $agente_users = get_users( array( 'role' => 'agente', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                                        foreach ( $agente_users as $ag_u ) {
                                            echo '<option value="' . esc_attr( $ag_u->ID ) . '">' . esc_html( $ag_u->display_name ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <button type="button" class="bottoncino-arancione btn-aggiungi-agente-nuovo" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="bg-light p-3 border rounded">
                                    <div class="d-flex flex-wrap gap-2 align-items-center" id="negozio_negAgentiRif_chips"></div>
                                    <div id="negozio_negAgentiRif_hidden_container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negIndirizzo" class="form-label">Indirizzo</label>
                        <input type="text" id="negozio_negIndirizzo" name="negozio_negIndirizzo" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negCap" class="form-label">CAP</label>
                        <input type="text" id="negozio_negCap" name="negozio_negCap" class="form-control" value="" maxlength="5" pattern="[0-9]{5}" inputmode="numeric" placeholder="5 cifre">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negComune" class="form-label">Comune</label>
                        <input type="text" id="negozio_negComune" name="negozio_negComune" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negProvincia" class="form-label">Provincia</label>
                        <input type="text" id="negozio_negProvincia" name="negozio_negProvincia" class="form-control" value="" maxlength="3" placeholder="es. RM">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negTel" class="form-label">Tel</label>
                        <input type="tel" id="negozio_negTel" name="negozio_negTel" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negEmail" class="form-label">Email</label>
                        <input type="email" id="negozio_negEmail" name="negozio_negEmail" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="negozio_negWhatsapp" class="form-label">WhatsApp</label>
                        <input type="text" id="negozio_negWhatsapp" name="negozio_negWhatsapp" class="form-control" value="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Crea negozio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="negozioModifica" tabindex="-1" aria-labelledby="negozioModificaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="negozioModificaLabel">Modifica negozio</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?php echo esc_url( home_url( '/modifica-negozio' ) ); ?>" name="formModificaNegozio">
                <?php wp_nonce_field( 'modifica_negozio_action', 'modifica_negozio_nonce' ); ?>
                <input type="hidden" name="negozio_id" id="modifica_negozio_id" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modifica_negozio_titolo" class="form-label">Nome negozio</label>
                        <input type="text" id="modifica_negozio_titolo" name="negozio_titolo" class="form-control" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negTipologia" class="form-label">Tipologia</label>
                        <select id="modifica_negozio_negTipologia" name="negozio_negTipologia" class="form-select">
                            <option value="Negozio">Negozio</option>
                            <option value="Dipartimento">Dipartimento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negAziendaRif" class="form-label">Azienda</label>
                        <select id="modifica_negozio_negAziendaRif" name="negozio_negAziendaRif" class="form-select">
                            <option value="">Nessuna</option>
                            <?php
                            $the_query_emitt_mod = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
                            if ( $the_query_emitt_mod->have_posts() ) {
                                while ( $the_query_emitt_mod->have_posts() ) {
                                    $the_query_emitt_mod->the_post();
                                    $emitt_id_mod = get_the_ID();
                                    $emitt_nome_mod = get_post_meta( $emitt_id_mod, 'emittNome', true );
                                    echo '<option value="' . esc_attr( $emitt_id_mod ) . '">' . esc_html( $emitt_nome_mod ) . '</option>';
                                }
                                wp_reset_postdata();
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negSalesmanagerRif" class="form-label">Sales manager</label>
                        <select id="modifica_negozio_negSalesmanagerRif" name="negozio_negSalesmanagerRif" class="form-select">
                            <option value="">Nessuno</option>
                            <?php
                            $sm_users_mod = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                            foreach ( $sm_users_mod as $u_mod ) {
                                echo '<option value="' . esc_attr( $u_mod->ID ) . '">' . esc_html( $u_mod->display_name ) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Store manager</label>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <p class="form-label text-muted small mb-2">Scegli uno Store manager e aggiungilo alla lista</p>
                                <div class="d-flex align-items-center gap-2">
                                    <select id="modifica_negozio_negStoremanagerRif_select" class="form-select flex-grow-1">
                                        <option value="">— Scegli —</option>
                                        <?php
                                        $stm_users_mod = get_users( array( 'role' => 'storemanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                                        foreach ( $stm_users_mod as $stm_u_mod ) {
                                            echo '<option value="' . esc_attr( $stm_u_mod->ID ) . '">' . esc_html( $stm_u_mod->display_name ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <button type="button" class="bottoncino-arancione btn-aggiungi-storemanager-modifica" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="bg-light p-3 border rounded">
                                    <div class="d-flex flex-wrap gap-2 align-items-center" id="modifica_negozio_negStoremanagerRif_chips"></div>
                                    <div id="modifica_negozio_negStoremanagerRif_hidden_container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Agenti</label>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                <p class="form-label text-muted small mb-2">Scegli un Agente e aggiungilo alla lista</p>
                                <div class="d-flex align-items-center gap-2">
                                    <select id="modifica_negozio_negAgentiRif_select" class="form-select flex-grow-1">
                                        <option value="">— Scegli —</option>
                                        <?php
                                        $agente_users_mod = get_users( array( 'role' => 'agente', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                                        foreach ( $agente_users_mod as $ag_u_mod ) {
                                            echo '<option value="' . esc_attr( $ag_u_mod->ID ) . '">' . esc_html( $ag_u_mod->display_name ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <button type="button" class="bottoncino-arancione btn-aggiungi-agente-modifica" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="bg-light p-3 border rounded">
                                    <div class="d-flex flex-wrap gap-2 align-items-center" id="modifica_negozio_negAgentiRif_chips"></div>
                                    <div id="modifica_negozio_negAgentiRif_hidden_container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negIndirizzo" class="form-label">Indirizzo</label>
                        <input type="text" id="modifica_negozio_negIndirizzo" name="negozio_negIndirizzo" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negCap" class="form-label">CAP</label>
                        <input type="text" id="modifica_negozio_negCap" name="negozio_negCap" class="form-control" value="" maxlength="5" pattern="[0-9]{5}" inputmode="numeric" placeholder="5 cifre">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negComune" class="form-label">Comune</label>
                        <input type="text" id="modifica_negozio_negComune" name="negozio_negComune" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negProvincia" class="form-label">Provincia</label>
                        <input type="text" id="modifica_negozio_negProvincia" name="negozio_negProvincia" class="form-control" value="" maxlength="3" placeholder="es. RM">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negTel" class="form-label">Tel</label>
                        <input type="tel" id="modifica_negozio_negTel" name="negozio_negTel" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negEmail" class="form-label">Email</label>
                        <input type="email" id="modifica_negozio_negEmail" name="negozio_negEmail" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="modifica_negozio_negWhatsapp" class="form-label">WhatsApp</label>
                        <input type="text" id="modifica_negozio_negWhatsapp" name="negozio_negWhatsapp" class="form-control" value="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-arancione">Modifica negozio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
    $stm_users_js = get_users( array( 'role' => 'storemanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
    $storemanager_display_names = array();
    foreach ( $stm_users_js as $u ) {
        $storemanager_display_names[ (string) $u->ID ] = $u->display_name;
    }
    $agente_users_js = get_users( array( 'role' => 'agente', 'orderby' => 'display_name', 'order' => 'ASC' ) );
    $agente_display_names = array();
    foreach ( $agente_users_js as $u ) {
        $agente_display_names[ (string) $u->ID ] = $u->display_name;
    }
} else {
    $storemanager_display_names = array();
    $agente_display_names = array();
    get_template_part('pagina-riservata');
}?>

<script>
var storemanagerDisplayNames = <?php echo json_encode( $storemanager_display_names ); ?>;
var agenteDisplayNames = <?php echo json_encode( $agente_display_names ); ?>;

function renderStoremanagerChip(container, hiddenContainer, id, label, removeClass) {
    var idStr = String(id);
    if (hiddenContainer.find('input[value="' + idStr + '"]').length) return;
    hiddenContainer.append('<input type="hidden" name="negozio_negStoremanagerRif[]" value="' + idStr.replace(/"/g, '&quot;') + '">');
    var chip = jQuery('<button type="button" class="btn btn-outline-secondary storemanager-chip">' + (label || idStr) + ' <i class="ph ph-x"></i></button>');
    chip.data('id', idStr);
    chip.on('click', function(e) {
        e.preventDefault();
        chip.remove();
        hiddenContainer.find('input[value="' + idStr + '"]').remove();
    });
    container.append(chip);
}

function renderAgenteChip(container, hiddenContainer, id, label) {
    var idStr = String(id);
    if (hiddenContainer.find('input[value="' + idStr + '"]').length) return;
    hiddenContainer.append('<input type="hidden" name="negozio_negAgentiRif[]" value="' + idStr.replace(/"/g, '&quot;') + '">');
    var chip = jQuery('<button type="button" class="btn btn-outline-secondary agente-chip">' + (label || idStr) + ' <i class="ph ph-x"></i></button>');
    chip.data('id', idStr);
    chip.on('click', function(e) {
        e.preventDefault();
        chip.remove();
        hiddenContainer.find('input[value="' + idStr + '"]').remove();
    });
    container.append(chip);
}

jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });

  // Nuovo: Aggiungi store manager
  jQuery('.btn-aggiungi-storemanager-nuovo').on('click', function() {
    var sel = jQuery('#negozio_negStoremanagerRif_select');
    var opt = sel.find('option:selected');
    if (!opt.length || !opt.val()) return;
    var container = jQuery('#negozio_negStoremanagerRif_chips');
    var hiddenContainer = jQuery('#negozio_negStoremanagerRif_hidden_container');
    renderStoremanagerChip(container, hiddenContainer, opt.val(), opt.text(), 'storemanager-chip');
  });

  // Modifica: Aggiungi store manager
  jQuery('.btn-aggiungi-storemanager-modifica').on('click', function() {
    var sel = jQuery('#modifica_negozio_negStoremanagerRif_select');
    var opt = sel.find('option:selected');
    if (!opt.length || !opt.val()) return;
    var container = jQuery('#modifica_negozio_negStoremanagerRif_chips');
    var hiddenContainer = jQuery('#modifica_negozio_negStoremanagerRif_hidden_container');
    renderStoremanagerChip(container, hiddenContainer, opt.val(), opt.text(), 'storemanager-chip');
  });

  jQuery('.btn-aggiungi-agente-nuovo').on('click', function() {
    var sel = jQuery('#negozio_negAgentiRif_select');
    var opt = sel.find('option:selected');
    if (!opt.length || !opt.val()) return;
    var container = jQuery('#negozio_negAgentiRif_chips');
    var hiddenContainer = jQuery('#negozio_negAgentiRif_hidden_container');
    renderAgenteChip(container, hiddenContainer, opt.val(), opt.text());
  });

  jQuery('.btn-aggiungi-agente-modifica').on('click', function() {
    var sel = jQuery('#modifica_negozio_negAgentiRif_select');
    var opt = sel.find('option:selected');
    if (!opt.length || !opt.val()) return;
    var container = jQuery('#modifica_negozio_negAgentiRif_chips');
    var hiddenContainer = jQuery('#modifica_negozio_negAgentiRif_hidden_container');
    renderAgenteChip(container, hiddenContainer, opt.val(), opt.text());
  });

  jQuery(document).on('click', '.btn-modifica-negozio', function() {
    var row = jQuery(this).closest('tr.rowNegozio');
    jQuery('#modifica_negozio_id').val(row.data('negozio-id') || '');
    jQuery('#modifica_negozio_titolo').val(row.data('titolo') || '');
    jQuery('#modifica_negozio_negTipologia').val(row.data('tipologia') || 'Negozio');
    jQuery('#modifica_negozio_negAziendaRif').val(row.data('azienda-rif') || '');
    jQuery('#modifica_negozio_negSalesmanagerRif').val(row.data('sm-rif') || '');
    jQuery('#modifica_negozio_negIndirizzo').val(row.data('indirizzo') || '');
    jQuery('#modifica_negozio_negCap').val(row.data('cap') || '');
    jQuery('#modifica_negozio_negComune').val(row.data('comune') || '');
    jQuery('#modifica_negozio_negProvincia').val(row.data('provincia') || '');
    jQuery('#modifica_negozio_negTel').val(row.data('tel') || '');
    jQuery('#modifica_negozio_negEmail').val(row.data('email') || '');
    jQuery('#modifica_negozio_negWhatsapp').val(row.data('whatsapp') || '');
    var storemanagerRif = (row.data('storemanager-rif') || '').toString();
    var ids = storemanagerRif ? storemanagerRif.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : [];
    var container = jQuery('#modifica_negozio_negStoremanagerRif_chips');
    var hiddenContainer = jQuery('#modifica_negozio_negStoremanagerRif_hidden_container');
    container.empty();
    hiddenContainer.empty();
    ids.forEach(function(id) {
      var label = storemanagerDisplayNames[id] || ('ID ' + id);
      renderStoremanagerChip(container, hiddenContainer, id, label, 'storemanager-chip');
    });
    var agentiRif = (row.data('agenti-rif') || '').toString();
    var agentiIds = agentiRif ? agentiRif.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : [];
    var agContainer = jQuery('#modifica_negozio_negAgentiRif_chips');
    var agHiddenContainer = jQuery('#modifica_negozio_negAgentiRif_hidden_container');
    agContainer.empty();
    agHiddenContainer.empty();
    agentiIds.forEach(function(id) {
      var label = agenteDisplayNames[id] || ('ID ' + id);
      renderAgenteChip(agContainer, agHiddenContainer, id, label);
    });
  });
});
</script>

<?php get_footer('vuoto');?>

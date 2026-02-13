<?php
/*Template name: verifica scadenze risorse*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Contratti in scadenza</strong></h1>
                <a title="Elenco risorse" href="<?php echo home_url(); ?>/elenco-risorse" class="ms-auto bottoncino-brand"><i class="ph-fill ph-users"></i></a>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <?php
                // Usa la funzione condivisa per verificare le scadenze
                $risorseInScadenza = verifica_scadenze_risorse();

                if (count($risorseInScadenza) > 0) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                    echo "<thead>";
                    echo "<tr>";
                    echo "<th scope='col'>Risorsa</th>";
                    echo "<th scope='col'>Data Scadenza</th>";
                    echo "<th scope='col'>Stato</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";

                    foreach ($risorseInScadenza as $risorsa) {
                        $colorePallino = '';
                        $testoStato = '';
                        $giorni = abs($risorsa['giorniRel']);

                        if ($risorsa['scaduto']) {
                            $colorePallino = '#dc3545';
                            if ($giorni == 0) {
                                $testoStato = 'Scaduto oggi';
                            } elseif ($giorni == 1) {
                                $testoStato = 'Scaduto da un giorno';
                            } else {
                                $testoStato = 'Scaduto da ' . $giorni . ' giorni';
                            }
                        } else {
                            $colorePallino = '#ffc107';
                            if ($giorni == 0) {
                                $testoStato = 'Scade oggi';
                            } elseif ($giorni == 1) {
                                $testoStato = 'Manca 1 giorno alla scadenza';
                            } else {
                                $testoStato = 'Mancano ' . $giorni . ' giorni alla scadenza';
                            }
                        }

                        $dataScadenzaArray = explode("-", $risorsa['scadenza']);
                        $dataScadenzaIta = $dataScadenzaArray[2] . "-" . $dataScadenzaArray[1] . "-" . $dataScadenzaArray[0];

                        echo "<tr>";
                        echo "<td><span style='display:inline-block;width:12px;height:12px;border-radius:50%;background-color:" . $colorePallino . ";margin-right:8px;vertical-align:middle;'></span><a href='" . home_url() . "/risorsa?rsr=" . $risorsa['id'] . "'>" . esc_html($risorsa['nome']) . "</a></td>";
                        echo "<td>" . esc_html($dataScadenzaIta) . "</td>";
                        echo "<td style='color:" . $colorePallino . ";'><strong>" . esc_html($testoStato) . "</strong></td>";
                        echo "</tr>";
                    }

                    echo "</tbody>";
                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-success' role='alert'>";
                    echo "<h4 class='alert-heading'>Nessuna scadenza imminente</h4>";
                    echo "<p>Non ci sono risorse con contratti in scadenza nei prossimi 14 giorni.</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php } else { 
    get_template_part('pagina-riservata');
} ?>

<?php get_footer();?>

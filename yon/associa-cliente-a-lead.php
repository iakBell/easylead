<?php
/*Template name: associa un cliente a un lead*/
?>
<?php get_header('vuoto');?>
    
<?php 

$qualeLead = $_POST['qualeLead'];
$KliIDxLead = $_POST['KliIDxLead'];
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Associa un cliente a un lead</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $qualeLead,
                    'post_status'  => 'publish',
                    'post_type' => 'leads',
                    'meta_input'   => array(
                        'leadIDKli' => $KliIDxLead
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Il cliente $KliIDxLead è assegnato al lead $qualeLead!</p>";
                    
                    if (!is_wp_error($post_id)) {
                    } else {
                        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                        echo $post_id->get_error_message();
                        echo "</p>";
                    }
                ?>


                <p class="text-center">
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-leads";
                        }, 2000);
                    </script>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
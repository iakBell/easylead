<?php
/*Template name: aggiorna descrizione prodotto*/
?>
    
<?php
$username = "srtanwfm_wp1";
$password = "E.0pT10AODj4iiKmv1A49";
$database = "srtanwfm_wp1";
$mysqli = new mysqli("localhost",$username,$password,$database);
$mysqli->select_db($database) or die( "Unable to select database");
$mysqli -> set_charset("utf8");

$prodottoP = $mysqli -> real_escape_string($_POST['prodottoP']);
$htmlP = $mysqli -> real_escape_string($_POST['htmlP']);

// $htmlP = htmlspecialchars($htmlP,ENT_QUOTES);
// $htmlP = html_entity_decode($htmlP);

$query = "UPDATE wp_posts
    SET post_content='{$htmlP}'
    WHERE id='{$prodottoP}'";

$mysqli->query($query);
$result = $prodottoP;

$mysqli->close();
?>

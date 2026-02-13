<?php 

// COLLEGAMENTO AL DB;
$username = "srtanwfm_wp1";
$password = "E.0pT10AODj4iiKmv1A49";
$database = "srtanwfm_wp1";
$mysqli = new mysqli("localhost", $username, $password, $database);
$mysqli->select_db($database) or die( "Errore di connessione al DB");

$query = "SELECT * FROM iva WHERE stato = 'attivo'";
$result = $mysqli->query($query);

$stampa = "<select id='selIva' name='selIva' class='form-select' aria-label='Seleziona Iva'>";
$stampa .= "<option value='0' selected>IVA</option>";


while($row = $result -> fetch_assoc()) {
  $stampa .= "<option>".$row['nome']."</option>";
}

$stampa .= "</select>";

printf ($stampa);
$result -> free_result();
$mysqli->close();
?>
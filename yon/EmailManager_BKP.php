<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// if ( is_user_logged_in() ) {

// Include PHPMailer solo se non è già caricato
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    require_once( get_template_directory() . '/PHPMailer/src/PHPMailer.php' );
    require_once( get_template_directory() . '/PHPMailer/src/SMTP.php' );
    require_once( get_template_directory() . '/PHPMailer/src/Exception.php' );
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailManager {

    public function TestEmail($ogg, $achi,$testo){
        $mail = new PHPMailer();

        // $mail->SMTPDebug = PHPMailer\SMTP::DEBUG_SERVER; 

        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'mail.edg-crm.it'; // Your SMTP host
        $mail->SMTPSecure = "ssl";
        $mail->SMTPAuth = true;
        $mail->Username = "noreply@edg-crm.it";
        $mail->Password = "GdeGde_2024";
        $mail->Port = 465;
 
        // Email Content
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $ogg;
        $mail->Body = $testo;
        // $mail->Body = '
        //     <html>
        //     <body>
        //         <div style="border:1px solid #c0c0c0; padding: 15px; width:500px;">
        //             <h1>email di prova</h1>
        //             <p>ciao questa è la mail di prova da Customizeyourlife</p>
        //             <hr/>
        //         </div>
        //     </body>
        //     </html>';
        // Sender and Recipient
        $mail->setFrom('noreply@edg-crm.it', 'EasyLead');
        // $mail->addAddress('iacopo.bellavia@gmail.com', 'Iak');
        if (is_array($achi)) {
            $totale = count($achi);
            for ($ac = 0; $ac < $totale; $ac++) {
                $mail->addAddress($achi[$ac], 'Utente');
            }
        } else {
            $mail->addAddress($achi, 'Utente');
        }
        //  $mail->addBCC($achi);

        // Send Email
        if ($mail->send()) {
            echo '<p class="text-center">Email inviata con successo!</p>';
        } else {
            echo '<p class="text-center">Non è stato possibile inviare il messaggio email<br>';
            echo 'Errore: ' . $mail->ErrorInfo."</p>";
        }

  
    }

    // public function InviaEmail($oggetto, $body, $email, $cliente){
    // public function InviaEmail(){

    //     $mail = new PHPMailer\PHPMailer();

    //     $mail->SMTPDebug = PHPMailer\SMTP::DEBUG_SERVER; 

    //     // SMTP Configuration
    //     // $mail->SMTPDebug=4;
    //     $mail->isSMTP();
    //     $mail->Host = 'mail.customizeyourlife.it';
    //     $mail->SMTPSecure = "ssl";
    //     $mail->SMTPAuth = true;
    //     $mail->Username = "noreply@customizeyourlife.it";
    //     $mail->Password = "Cus.Cus_12345";
    //     $mail->Port = 465;
    //     // TEST ALTRO SMTP ESTeRNO
    //     // $mail->Host = 'smtps.aruba.it';
    //     // $mail->SMTPSecure = "ssl";
    //     // $mail->SMTPAuth = true;
    //     // $mail->Username = "no-reply@cmspoint.it";
    //     // $mail->Password = "Cm$.Poi!12345";
    //     // $mail->Port = 465;
 
    //     // Email Content
    //     $mail->isHTML(true);
    //     // $mail->Subject = $oggetto;
    //     // $mail->Body = $body;
    //     $mail->Subject = 'oggetto';
    //     $mail->Body = 'body';
        
    //     // Sender and Recipient
    //     $mail->setFrom('noreply@customizeyourlife.it', 'Customize Your Life');
    //     // $mail->addAddress($email, $cliente);
    //     $mail->addAddress('iacopo.bellavia@gmail.com', 'Iak');

    //     // Send Email
    //     if ($mail->send()) {
    //        return true;
    //     } else {
    //         throw new Exception($mail->ErrorInfo);
    //     }

  
    // }

    // public function InviaEmail2($oggetto, $email, $cliente){

    //     $mail = new PHPMailer\PHPMailer();

    //     $mail->SMTPDebug = PHPMailer\SMTP::DEBUG_SERVER; 

    //     // SMTP Configuration
    //     // $mail->SMTPDebug=4;
    //     $mail->isSMTP();
    //     $mail->Host = 'mail.customizeyourlife.it';
    //     $mail->SMTPSecure = "ssl";
    //     $mail->SMTPAuth = true;
    //     $mail->Username = "noreply@customizeyourlife.it";
    //     $mail->Password = "Cus.Cus_12345";
    //     $mail->Port = 465;
    //     // TEST ALTRO SMTP ESTeRNO
    //     // $mail->Host = 'smtps.aruba.it';
    //     // $mail->SMTPSecure = "ssl";
    //     // $mail->SMTPAuth = true;
    //     // $mail->Username = "no-reply@cmspoint.it";
    //     // $mail->Password = "Cm$.Poi!12345";
    //     // $mail->Port = 465;
 
    //     // Email Content
    //     $mail->isHTML(true);
    //     $mail->Subject = $oggetto;
    //     $mail->Body = "body";
        
    //     // Sender and Recipient
    //     $mail->setFrom('noreply@customizeyourlife.it', 'Customize Your Life');
    //     $mail->addAddress($email, $cliente);

    //     // Send Email
    //     if ($mail->send()) {
    //        return true;
    //     } else {
    //         throw new Exception($mail->ErrorInfo);
    //     }

  
    // }

    // public function PagamentoOk($cliente, $email, $totalePagato) {

    //     try {
            
    //         $oggetto = "customizeyourlife - Pagamento avvenuto con successo";

    //         $body = '
    //         <html>
    //         <body>
    //             <div style="border:1px solid #c0c0c0; background-color: #f9f9f9; padding: 15px; max-width:600px;">
    //                 <h1>Il tuo pagamento è andato a buon fine</h1>
    //                 <p>Ciao <b>'. $cliente .'</b> grazie per il tuo acquisto su fitland</p>
    //                 <p>Quanto prima invieremo i prodotti che hai ordinato.</p>
    //                 <hr/>
    //                 <b>Grazie da tutto lo staff</b>
    //             </div>
    //         </body>
    //         </html>';

    //         $this->InviaEmail($oggetto, $body, $email, $cliente);

    //         return true;

    //     } catch (Exception $e) {
    //         echo "Email non inviata. Errore: " . $e->getMessage();
    //         return false;
    //     }

    // }

    // public function PagamentoKO($cliente, $email, $totalePagato) {

    //     try {
            
    //         $oggetto = "customizeyourlife - Pagamento non riuscito";

    //         $body = '
    //         <html>
    //         <body>
    //             <div style="border:1px solid #c0c0c0; background-color: #f0f0f0; padding: 15px; max-width:600px;">
    //                 <h1>Il tuo pagamento non è andato a buon fine</h1>
    //                 <p>Ciao <b>'. $cliente .'</b> non siamo riusciti ad elaborare la tua richiesta di pagamento.</p>
    //                 <p>Per favore, riprova o contatta il nostro servizio assistenza.</p>
    //                 <hr/>
    //                 <b>Grazie da tutto lo staff</b>
    //             </div>
    //         </body>
    //         </html>';

    //         $this->InviaEmail($oggetto, $body, $email, $cliente);

    //         return true;

    //     } catch (Exception $e) {
    //         echo "Email non inviata. Errore: " . $e->getMessage();
    //         return false;
    //     }

    // }

}
// }

?>
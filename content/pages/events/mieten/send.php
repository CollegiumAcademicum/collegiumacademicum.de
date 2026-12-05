<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../../php_libs/PHPMailer/src/Exception.php';
require '../../php_libs/PHPMailer/src/PHPMailer.php';
require '../../php_libs/PHPMailer/src/SMTP.php';

require_once '../../php_libs/formr/class.formr.php';

require '../../php_libs/IPLogger/ip-logging.php';
require __DIR__ . '/../lib/altcha.php';
$log_file = 'spam-protection.log';

// Check if the logfile exists, if not create it with the correct format
if (!file_exists($log_file)) {
    $initial_content = "ip,tries,last_attempt\n";
    file_put_contents($log_file, $initial_content);
}

// NOTE:The field mail is a fake field for spam protection
$fields = ['full_name', 'email', 'phone', 'event', 'date', 'time_start', 'time_end',
'number_guests', 'freetext', 'mail'];

$i18n = [
    "de" => [
        "full_name" => "Name",
        "email" => "E-mail",
        "phone" => "Telefonnummer",
        "event" => "Veranstaltung",
        "date" => "Datum der Veranstaltung",
        "time_start" => "Uhrzeit Beginn",
        "time_end" => "Uhrzeit Ende",
        "number_guests" => "Ungefähre Personenanzahl",
        "request-sent" => "raumanfrage-verschickt",
        "freetext" => "Freies Kontaktfeld",
        "dear" => "Liebe*r",
        "request" => "Anfrage",
        "mail-message" => "Vielen Dank für deine Raumanfrage!\nMit dieser Nachricht bestätigen wir, dass wir deine Anfrage erhalten haben. Wir werden uns in Kürze bei dir melden.",
        "with-data" => "Wir haben folgende Daten empfangen:",
        "free-text-note" => "Hinweis: Längere Freitext-Antworten sind aus Sicherheits- und Datenschutzgründen in dieser Bestätigung nicht enthalten. Sie sind bei uns vollständig angekommen.",
        "spam-protection" => "spamschutz",
    ]];

// Creates the form: command inserts the html form tag
$form = new Formr();

function send_mail($from, $to, $data, $lang, $with_message) {
    global $i18n;
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $hr = "\n\n" . str_repeat("-", 45) . "\n\n";

    try {
        call_user_func_array(array($mail, "setFrom"), $from);
        call_user_func_array(array($mail, "addAddress"), $to);
        call_user_func_array(array($mail, "addReplyTo"), $from);

        $mail->Subject = "{$i18n[$lang]['request']} Veranstaltung CA // {$data['full_name']}";
        $body = "";

        if ($with_message) {
            $body .= "{$i18n[$lang]['dear']} {$data['full_name']},";
            $body .= "\n\n{$i18n[$lang]['mail-message']}";
        }

        $body .= $hr;
        $body .= "{$i18n[$lang]['with-data']}\n\n";
        foreach ($data as $key => $value) {
            // do not echo free text back to the (unverified) address
            if ($with_message && in_array($key, ['freetext'])) continue;
            $_val = wordwrap(str_replace("\n", "\n\t", $value), 60, "\n\t");
            $body .= "{$i18n[$lang][$key]}:\n";
            $body .= "\t{$_val}\n";
        }
        if ($with_message) {
            $body .= "\n{$i18n[$lang]['free-text-note']}\n";
        }
        $body .= $hr;

        # if ($with_message) {
        #     $body .= $i18n[$lang]["privacy-notice"];
        # }

        $mail->Body = $body;
        $mail->send();
    } catch (Exception $e) {
        echo "Message from {$from[0]} to {$to[0]} could not be sent.\nMailer Error: {$mail->ErrorInfo}.\nPlease, contact m_frank@collegiumacademicum.de";
    }
}

// check in the ip logs for computer who try to sent more than three times
function check_for_spam($logs, $ip_address) {
    $hashed_ip = hash('sha256', $ip_address);
    foreach ($logs as $log) {
        if($log['ip'] == $hashed_ip and $log['tries'] > 3) {
            return true;
        }
    }
    return false;
}
    

if($form->submit()){
    $lang = $form->post("language");
    if (!in_array($lang, ['de'])) {
        header('Location:./');
        exit;
    }
    // log ip address
    $ip_address = get_ip_addr();
    $logs = read_logs($log_file);
    $logs = update_logs($logs, $ip_address);
    write_logs($logs, $log_file);

    // spam protection
    $spam = check_for_spam($logs, $ip_address);
    $altcha_ok = altcha_valid($_POST["altcha"] ?? "");
    // the confirmation mail goes to this address, so it must be a real, single address
    $email = trim((string) $form->post('email'));
    $email_ok = filter_var($email, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($email) <= 254;
    $fake_mail_field = $form->post("mail");
    if ($altcha_ok and $email_ok and $fake_mail_field == "" and ! $spam ) {
        $data = [];
    	foreach ($fields as $field) {
        	$_dat = ($field === 'email') ? $email : (string) $form->post($field);
        	// single-line fields must not contain line breaks
        	if (in_array($field, ['email', 'full_name', 'preferred_name', 'pronouns', 'phone', 'subject', 'age'])) {
        	    $_dat = str_replace(["\r", "\n"], ' ', $_dat);
        	}
        	// just a sanity check, shouldnt happen but if somebody does shenanigans this will cut it down
        	if (mb_strlen($_dat, 'utf8') > 2500) {
            	   $_dat = mb_substr($_dat, 0, 2500, 'utf8');
        	}	   
        $data[$field] = $_dat;
    	}

    	$applicant = array($data["email"], $data['full_name']);

    	$contact = array("aula@collegiumacademicum.de", "Collegium Academicum");

    	// Send the mail to the applicant as a confirmation
    	send_mail($contact, $applicant, $data, $lang, True);

    	// Send the mail to us @ posteo
    	send_mail($applicant, $contact, $data, $lang, False);

    	header("Location:/{$i18n[$lang]["request-sent"]}");
    	exit;
    } else {
       header("Location:/{$i18n[$lang]["spam-protection"]}");
       exit;
    }
} else {
    header("Location:./");
    exit;
}
?>

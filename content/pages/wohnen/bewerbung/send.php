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

// NOTE:The field mail is a fake field for spam protection
$fields = ['full_name', 'email', 'age', 'phone', 'leitbild', 'selbstverwaltung',
'sonstiges', 'activity_in_ca', 'occupation', 'occupation_subject', 'pronouns', 'flinta',
'barrier_free', 'children', 'language_application_day', 'knowledge_ca', 'already_applied', 'move_in_date', 'mail'];

$i18n = [
    "de" => [
        "full_name" => "Name",
        "email" => "E-mail",
		"phone" => "Telefonnummer",
        "age" => "Geburtstag",
        "leitbild" => "Leitbild",
        "selbstverwaltung" => "Selbstverwaltung",
        "sonstiges" => "Über dich",
        "activity_in_ca" => "Aktivität im CA",
        "already_applied" => "Schon einmal beworben",
		"move_in_date" => "Gewünschtes Einzugsdatum",
        "occupation" => "offizielle Tätigkeit",
        "occupation_subject" => "Fach/Beruf",
        "pronouns" => "Pronomen",
		"flinta" => "FLINTA",
        "barrier_free" => "Barrierefreiheit",
        "children" => "Kinder",
        "language_application_day" => "Sprache",
	"knowledge_ca" => "Wie kommst du auf das CA",
        "application" => "Bewerbung",
        "application-sent" => "bewerbung-verschickt",
	"spam-protection" => "spamschutz",
        "mail-message" => "Vielen Dank für deine Bewerbung beim CA!\nWir freuen uns, dass du bei uns einziehen möchtest. Mit dieser Nachricht bestätigen wir, dass wir deine Bewerbung erhalten haben. Bitte beachte, dass wir uns erst nach Ende der Bewerbungsfrist bei dir melden, weil wir je nach Anzahl der Bewerbungen ggf. auslosen müssen, welche Bewerber*innen wir zum Kennenlerntag einladen können. Falls du Fragen zu deiner Bewerbung hast, kannst du einfach auf diese E-Mail antworten.",
        "with-data" => "Wir haben folgende Daten empfangen:",
        "free-text-note" => "Hinweis: Längere Freitext-Antworten sind aus Sicherheits- und Datenschutzgründen in dieser Bestätigung nicht enthalten. Sie sind bei uns vollständig angekommen.",
        "privacy-notice" => "Wir behalten diese Daten nur für die Dauer deiner Bewerbung. Danach werden sie gelöscht. Auf https://collegiumacademicum.de/datenschutz/ findest du weitere Informationen zu unserer Datenschutzerklärung.",
        "dear" => "Liebe*r",
        "check_education_status" => "Hat die Richtlinien über den Ausbildungsstatus wahrgenommen",
    ],
    "en" => [
        "full_name" => "Name",
        "email" => "E-mail",
		"phone" => "Phone Number",
        "age" => "Birthday",
        "leitbild" => "Our Vision",
        "selbstverwaltung" => "Self-management",
        "sonstiges" => "About you",
        "activity_in_ca" => "Activity in CA",
        "already_applied" => "Already applied",
		"move_in_date" => "Wants to move in on",
        "occupation" => "Occupation",
        "occupation_subject" => "Subject/Job",
        "pronouns" => "Pronouns",
		"flinta" => "FLINTA",
        "barrier_free" => "Accessibility",
        "children" => "Children",
        "language_application_day" => "Language",
	"knowledge_ca" => "How do you know about the CA",
        "application" => "Application",
        "application-sent" => "en/application-sent",
	"spam-protection" => "en/spam-protection",
        "mail-message" => "Thank you for your application to the CA!\nWe are happy that you are interested in moving into our dormitory. With this message we confirm that we have received your application. Please note that we will only contact you after the application deadline, because depending on the number of applications, we may have to draw lots to decide which applicants we can invite to the get-to-know day. If you have any questions about your application, you can reply to this email.",
        "with-data" => "We received the following data:",
        "free-text-note" => "Note: Longer free-text answers are not shown in this confirmation for security and data protection reasons. We have received them in full.",
        "privacy-notice" => "We are keeping this data only for the duration of your application, after which it will be deleted. Please see https://collegiumacademicum.de/datenschutz/ for further information about our privacy policy.",
        "dear" => "Dear",
        "check_education_status" => "Checked for educational status for moving in",
    ]];
// $number_of_inboxes = 4;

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

        $mail->Subject = "{$i18n[$lang]['application']} {$data['full_name']} Collegium Academicum";
        $body = "";

        if ($with_message) {
            $body .= "{$i18n[$lang]['dear']} {$data['full_name']},";
            $body .= "\n\n{$i18n[$lang]['mail-message']}";
        }

        $body .= $hr;
        $body .= "{$i18n[$lang]['with-data']}\n\n";
        foreach ($data as $key => $value) {
            // do not echo free text back to the (unverified) address
            if ($with_message && in_array($key, ['leitbild', 'selbstverwaltung', 'sonstiges'])) continue;
            $_val = wordwrap(str_replace("\n", "\n\t", $value), 60, "\n\t");
            $body .= "{$i18n[$lang][$key]}:\n";
            $body .= "\t{$_val}\n";
        }
        if ($with_message) {
            $body .= "\n{$i18n[$lang]['free-text-note']}\n";
        }
        $body .= $hr;

        if ($with_message) {
            $body .= $i18n[$lang]["privacy-notice"];
        }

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
    if (!in_array($lang, ['de', 'en'])) {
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

    	// The id of the auswahl team this email goes to
    	// $rid = rand(1,$number_of_inboxes);
    	$contact = array("einziehen@collegiumacademicum.de", "Collegium Academicum");

    	// Send the mail to the applicant as a confirmation
    	send_mail($contact, $applicant, $data, $lang, True);

    	// Send the mail to us @ posteo
    	send_mail($applicant, $contact, $data, $lang, False);

    	header("Location:/{$i18n[$lang]["application-sent"]}");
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

<?php
$formtype = $_POST['contactform'] ?? null;
$subject = '';

if ($formtype == '1') {
    $subject = "designversestudios-home: " . ($_POST['Name'] ?? 'Unknown');
}

// Get the IP address
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}

// Get IP info
$ipdat = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));
$ipaddress = $ip;
$country = $ipdat->geoplugin_countryName ?? 'Unknown';
$city = $ipdat->geoplugin_city ?? 'Unknown';
$timeZone = $ipdat->geoplugin_timezone ?? 'Unknown';

// Prepare Email Content
$data = '<table style="width:100%; border: 1px solid black; border-collapse: collapse;">';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Name</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_POST['name'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Email</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_POST['email'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Phone</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_POST['phone'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Message</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_POST['message'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">IP</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$ipaddress.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Country</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$country.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">City</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$city.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Time Zone</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$timeZone.'</td></tr>';
$data .= '</table>';

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";

// Send emails
$mailSent1 = mail("huzaifamalikmalik465@gmail.com", $subject, $data, $headers);
$mailSent2 = mail("mark@designversestudios.com", $subject, $data, $headers);
$mailSent3 = mail("info@designversestudios.com", $subject, $data, $headers);

if ($mailSent1 && $mailSent2 && $mailSent3) {
    header('Location: https://designversestudios.com/thank-you');
    exit();
} else {
    echo 'Mail failed to send. Error details: ';
    print_r(error_get_last());
}
?>

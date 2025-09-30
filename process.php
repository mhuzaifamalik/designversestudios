<?php
$formtype = $_POST['contactform'] ?? null;
$subject = '';

if ($formtype == '1') {
    $subject = "designversestudios: " . ($_POST['Name'] ?? 'Unknown');
}
   $subject = "designversestudios: " . ($_POST['shopfiy-development'] ?? 'Unknown');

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

// Prepare email data
$data = '<table style="width:100%; border: 1px solid black; border-collapse: collapse;">';
// foreach ($_POST as $key => $value) {
//     $keyFormatted = ucwords(str_replace('_', ' ', $key));
//     $data .= '<tr>
//         <td style="border: 1px solid black; border-collapse: collapse; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">' . $keyFormatted . '</td>
//         <td style="border: 1px solid black; border-collapse: collapse; padding: 15px; text-align: left; font-size:15px;">' . htmlspecialchars($value) . '</td>
//     </tr>';
// }

// Prepare Email Content
$data = '<table style="width:100%; border: 1px solid black; border-collapse: collapse;">';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Name</td><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_GET['Name'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Email</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_GET['Email'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Phone</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_GET['Phone'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Message</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.($_GET['Message'] ?? '').'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">IP</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$ipaddress.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Country</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$country.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">City</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$city.'</td></tr>';
$data .= '<tr><td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px; font-weight: 500;">Time Zone</td>
            <td style="border: 1px solid black; padding: 15px; text-align: left; font-size:15px;">'.$timeZone.'</td></tr>';
$data .= '</table>';

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";

// Send emails
$mailSent1 = mail("huzaifamalikmalik465@gmail.com", $subject, $data, $headers);
$mailSent2 = mail("mark@designversestudios.com", $subject, $data, $headers);
$mailSent3 = mail("info@designversestudios.com", $subject, $data, $headers);

if ($mailSent1 && $mailSent2) {
    header('Location: thank-you.php');
    echo json_encode(['status' => '1', 'data' => 'Mail Sent']);
} else {
    header('Location: thank-you.php');
    echo json_encode(['status' => '0', 'data' => 'Some error occurred']);
}
?>
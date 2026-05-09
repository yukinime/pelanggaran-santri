<?php date_default_timezone_set('Asia/Jakarta'); session_start();
function random($length) {
    // Define the character set
    $data = '1234567890AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSstuuUvVwWxXyYyZz';
    
    // Initialize the resulting string
    $string = '';
    
    // Loop to generate the random string
    for ($i = 0; $i < $length; $i++) {
        // Secure random selection of a character
        $pos = random_int(0, strlen($data) - 1);
        $string .= $data[$pos];
    }
    
    // Return the random string
    return $string;
}

require 'config.php';
require 'rootcon.php';

if(empty($_GET['thisposition'])){
    header('location:../login');
    exit;
}

$ru = new con();
$to = $_GET['thisposition'];

if($to == md5('login')){
    $ru->login($con, $_POST['username'], $_POST['password']);
} elseif($to == md5('logout')){
    $ru->logout();
} else {
    header('location:../login');
    exit;
}

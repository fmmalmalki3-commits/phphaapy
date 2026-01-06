<?php
$name = $_POST['name'];
$email = $_POST['email'];
$corse = $_POST['corse'];

$xml = new DOMDocument ();
$xml->load ('trainee.xml');

$root = $xml->getElementsByTagName('trainees')->item(0);
$trainee = $xml->createElement('trainee');

$trainee->appendChild($xml->createElement('name' ,
$name));
$trainee->appendChild($xml->createElement('email' ,
$email));
$trainee->appendChild($xml->createElement('corse' ,
$corse));

$root->appendChild($trainee);
$xml-> save('trainee.xml');
header("Location:traineesee.html");
exit;
?>

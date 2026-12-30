<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$type=$_GET['type']??''; $date=$_GET['pickup_date']??'';
$url='cars.php';
if($type==='bike') $url='bikes.php';
if($type==='car') $url='cars.php';
redirect($url.($date?'?pickup_date='.urlencode($date):''));

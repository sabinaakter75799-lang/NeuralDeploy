<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);
$c=$conn->query('SELECT id,name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$s=$conn->query('SELECT id,name FROM skills ORDER BY name')->fetch_all(MYSQLI_ASSOC);
respond(['status'=>'success','categories'=>$c,'skills'=>$s]);

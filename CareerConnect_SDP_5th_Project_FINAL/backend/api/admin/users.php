<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);$r=$conn->query('SELECT id,full_name,email,department,phone,role,status,created_at FROM users ORDER BY created_at DESC');respond(['status'=>'success','users'=>$r->fetch_all(MYSQLI_ASSOC)]);

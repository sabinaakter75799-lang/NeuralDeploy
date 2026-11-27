<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $id=require_login();
$s=$conn->prepare('SELECT id,full_name,email,department,phone,address,university,education_level,skills,area_of_interest,role,status,created_at FROM users WHERE id=?');
$s->bind_param('i',$id); $s->execute(); $u=$s->get_result()->fetch_assoc();
if(!$u || $u['status']!=='active') respond(['status'=>'error','message'=>'Account is unavailable.'],401);
respond(['status'=>'success','user'=>$u]);

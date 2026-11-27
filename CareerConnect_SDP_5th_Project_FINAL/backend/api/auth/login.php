<?php
require_once __DIR__.'/../../includes/bootstrap.php'; method_is('POST');
$d=request_data(); $email=strtolower(trim((string)($d['email']??''))); $password=(string)($d['password']??'');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='') respond(['status'=>'error','message'=>'Enter a valid email and password.'],422);
$s=$conn->prepare('SELECT id,full_name,email,password_hash,role,status FROM users WHERE email=? LIMIT 1');
$s->bind_param('s',$email); $s->execute(); $u=$s->get_result()->fetch_assoc();
if(!$u || $u['status']!=='active' || !password_verify($password,$u['password_hash'])) respond(['status'=>'error','message'=>'Incorrect email or password, or account is blocked.'],401);
session_regenerate_id(true);
$_SESSION['user_id']=(int)$u['id']; $_SESSION['name']=$u['full_name']; $_SESSION['email']=$u['email']; $_SESSION['role']=$u['role'];
respond(['status'=>'success','message'=>'Login successful.','user'=>['id'=>(int)$u['id'],'full_name'=>$u['full_name'],'email'=>$u['email'],'role'=>$u['role']]]);

<?php
require_once __DIR__.'/../../includes/bootstrap.php'; method_is('POST');
$d=request_data();
$name=trim((string)($d['full_name']??$d['name']??''));
$email=strtolower(trim((string)($d['email']??'')));
$password=(string)($d['password']??'');
$confirm=(string)($d['confirm_password']??$d['confirmPassword']??'');
$department=trim((string)($d['department']??''));
$phone=trim((string)($d['phone']??''));
$role=(string)($d['role']??'student');
if(!in_array($role,['student','job_seeker','employer'],true)) respond(['status'=>'error','message'=>'Please select a valid account role.'],422);
if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) respond(['status'=>'error','message'=>'Enter your full name and a valid email address.'],422);
if(strlen($password)<8) respond(['status'=>'error','message'=>'Password must contain at least 8 characters.'],422);
if($password!==$confirm) respond(['status'=>'error','message'=>'Password and confirm password do not match.'],422);
$hash=password_hash($password,PASSWORD_DEFAULT);
try {
  $s=$conn->prepare("INSERT INTO users(full_name,email,password_hash,department,phone,role,status) VALUES(?,?,?,?,?,?, 'active')");
  $s->bind_param('ssssss',$name,$email,$hash,$department,$phone,$role); $s->execute();
  respond(['status'=>'success','message'=>'Registration successful as '.(['job_seeker'=>'Job Seeker','employer'=>'Employer','student'=>'Student'][$role]).'. Please log in.','user_id'=>$s->insert_id],201);
} catch(mysqli_sql_exception $e) {
  if((int)$e->getCode()===1062) respond(['status'=>'error','message'=>'This email is already registered.'],409);
  respond(['status'=>'error','message'=>'Registration could not be completed.'],500);
}

<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']); method_is('POST'); $d=request_data();
$name=trim((string)($d['full_name']??'')); $department=trim((string)($d['department']??'')); $phone=trim((string)($d['phone']??''));
$address=trim((string)($d['address']??'')); $university=trim((string)($d['university']??'')); $education=trim((string)($d['education_level']??'')); $skills=trim((string)($d['skills']??'')); $interest=trim((string)($d['area_of_interest']??''));
if($name==='') respond(['status'=>'error','message'=>'Full name is required.'],422);
$s=$conn->prepare('UPDATE users SET full_name=?,department=?,phone=?,address=?,university=?,education_level=?,skills=?,area_of_interest=? WHERE id=?');
$s->bind_param('ssssssssi',$name,$department,$phone,$address,$university,$education,$skills,$interest,$uid); $s->execute(); $_SESSION['name']=$name; respond(['status'=>'success','message'=>'Profile updated successfully.']);
?>
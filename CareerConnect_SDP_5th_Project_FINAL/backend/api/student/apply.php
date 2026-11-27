<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']); method_is('POST'); $d=request_data();
$jid=(int)($d['job_id']??0); $cover=trim((string)($d['cover_letter']??''));
if($jid<1) respond(['status'=>'error','message'=>'Select a valid job.'],422);
$c=$conn->prepare("SELECT id FROM jobs WHERE id=? AND status='active' AND (application_deadline IS NULL OR application_deadline>=CURDATE())"); $c->bind_param('i',$jid); $c->execute();
if(!$c->get_result()->num_rows) respond(['status'=>'error','message'=>'This job is not available.'],404);
try{$s=$conn->prepare('INSERT INTO applications(user_id,job_id,cover_letter) VALUES(?,?,?)');$s->bind_param('iis',$uid,$jid,$cover);$s->execute();$n=$conn->prepare("INSERT INTO notifications(user_id,title,message) VALUES(?,?,?)");$nt='Application submitted';$nm='Your application has been submitted successfully.';$n->bind_param('iss',$uid,$nt,$nm);$n->execute();respond(['status'=>'success','message'=>'Application submitted successfully.'],201);}catch(mysqli_sql_exception $e){if((int)$e->getCode()===1062)respond(['status'=>'error','message'=>'You have already applied for this job.'],409);respond(['status'=>'error','message'=>'Application failed.'],500);}

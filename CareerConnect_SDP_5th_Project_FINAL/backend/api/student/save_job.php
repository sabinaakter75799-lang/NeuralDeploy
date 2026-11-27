<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']); method_is('POST'); $d=request_data(); $jid=(int)($d['job_id']??0);
if($jid<1)respond(['status'=>'error','message'=>'Select a valid job.'],422);
$c=$conn->prepare("SELECT id FROM jobs WHERE id=? AND status='active'");$c->bind_param('i',$jid);$c->execute();if(!$c->get_result()->num_rows)respond(['status'=>'error','message'=>'Job not found.'],404);
try{$s=$conn->prepare('INSERT INTO saved_jobs(user_id,job_id) VALUES(?,?)');$s->bind_param('ii',$uid,$jid);$s->execute();respond(['status'=>'success','message'=>'Job saved successfully.'],201);}catch(mysqli_sql_exception $e){if((int)$e->getCode()===1062)respond(['status'=>'success','message'=>'This job is already saved.']);respond(['status'=>'error','message'=>'Could not save this job.'],500);}

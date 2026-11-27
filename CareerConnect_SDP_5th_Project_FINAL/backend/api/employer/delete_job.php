<?php
require_once __DIR__.'/../../includes/bootstrap.php';$uid=require_role(['employer','admin']);method_is('POST');$d=request_data();$id=(int)($d['job_id']??0);if($id<1)respond(['status'=>'error','message'=>'Invalid job.'],422);
if(($_SESSION['role']??'')==='admin')$s=$conn->prepare('DELETE FROM jobs WHERE id=?');else $s=$conn->prepare('DELETE FROM jobs WHERE id=? AND employer_id=?');
if(($_SESSION['role']??'')==='admin')$s->bind_param('i',$id);else $s->bind_param('ii',$id,$uid);$s->execute();if(!$s->affected_rows)respond(['status'=>'error','message'=>'Job not found or you do not own it.'],404);respond(['status'=>'success','message'=>'Job and related saved-job/application records deleted.']);
?>
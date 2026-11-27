<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']); method_is('POST'); $d=request_data(); $jid=(int)($d['job_id']??0);
if($jid<1)respond(['status'=>'error','message'=>'Select a valid job.'],422);
$s=$conn->prepare('DELETE FROM saved_jobs WHERE user_id=? AND job_id=?');$s->bind_param('ii',$uid,$jid);$s->execute();respond(['status'=>'success','message'=>'Saved job removed.']);

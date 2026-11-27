<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']);
$s=$conn->prepare('SELECT j.id,j.title,j.company,j.location,j.job_type,j.category,j.salary,j.application_deadline,s.created_at AS saved_at FROM saved_jobs s JOIN jobs j ON j.id=s.job_id WHERE s.user_id=? AND j.status=\'active\' ORDER BY s.created_at DESC');
$s->bind_param('i',$uid);$s->execute();respond(['status'=>'success','jobs'=>$s->get_result()->fetch_all(MYSQLI_ASSOC)]);

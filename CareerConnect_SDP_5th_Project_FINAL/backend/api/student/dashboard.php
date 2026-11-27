<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']);
$s=$conn->prepare("SELECT COUNT(*) AS total, SUM(status='shortlisted') AS shortlisted, SUM(status='accepted') AS accepted, SUM(status='rejected') AS rejected FROM applications WHERE user_id=?");$s->bind_param('i',$uid);$s->execute();$stats=$s->get_result()->fetch_assoc();
respond(['status'=>'success','stats'=>['total'=>(int)$stats['total'],'shortlisted'=>(int)$stats['shortlisted'],'accepted'=>(int)$stats['accepted'],'rejected'=>(int)$stats['rejected']]]);

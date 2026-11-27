<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $eid=require_role(['employer','admin']);
$s=$conn->prepare('SELECT j.*,COUNT(a.id) AS applicant_count FROM jobs j LEFT JOIN applications a ON a.job_id=j.id WHERE j.employer_id=? GROUP BY j.id ORDER BY j.created_at DESC');$s->bind_param('i',$eid);$s->execute();respond(['status'=>'success','jobs'=>$s->get_result()->fetch_all(MYSQLI_ASSOC)]);

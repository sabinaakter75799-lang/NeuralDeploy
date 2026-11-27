<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $id=(int)($_GET['id']??0);
if($id<1) respond(['status'=>'error','message'=>'A valid job id is required.'],422);
$s=$conn->prepare("SELECT j.*,u.full_name AS employer_name FROM jobs j LEFT JOIN users u ON u.id=j.employer_id WHERE j.id=? AND j.status='active'");
$s->bind_param('i',$id); $s->execute(); $job=$s->get_result()->fetch_assoc();
if(!$job) respond(['status'=>'error','message'=>'Job not found or no longer available.'],404);
respond(['status'=>'success','job'=>$job]);

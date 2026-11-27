<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $eid=require_role(['employer','admin']); $jid=(int)($_GET['job_id']??0); if($jid<1)respond(['status'=>'error','message'=>'Select a valid job.'],422);
if(($_SESSION['role']??'')==='admin'){$own=$conn->prepare('SELECT id FROM jobs WHERE id=?');$own->bind_param('i',$jid);}else{$own=$conn->prepare('SELECT id FROM jobs WHERE id=? AND employer_id=?');$own->bind_param('ii',$jid,$eid);}
$own->execute();if(!$own->get_result()->num_rows)respond(['status'=>'error','message'=>'Job not found or not owned by you.'],404);
$s=$conn->prepare('SELECT a.id AS application_id,a.status,a.cover_letter,a.applied_at,u.id AS student_id,u.full_name,u.email,u.department,u.phone FROM applications a JOIN users u ON u.id=a.user_id WHERE a.job_id=? ORDER BY a.applied_at DESC');$s->bind_param('i',$jid);$s->execute();respond(['status'=>'success','applicants'=>$s->get_result()->fetch_all(MYSQLI_ASSOC)]);

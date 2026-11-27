<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $uid=require_role(['student','job_seeker']);
if(($_SERVER['REQUEST_METHOD']??'GET')==='DELETE'){ $d=request_data(); $id=(int)($d['application_id']??0); if($id<1)respond(['status'=>'error','message'=>'Invalid application.'],422); $x=$conn->prepare('DELETE FROM applications WHERE id=? AND user_id=?');$x->bind_param('ii',$id,$uid);$x->execute();if(!$x->affected_rows)respond(['status'=>'error','message'=>'Application not found or already deleted.'],404);respond(['status'=>'success','message'=>'Application deleted successfully.']); }
$s=$conn->prepare('SELECT a.id AS application_id,a.status,a.cover_letter,a.applied_at,j.id AS job_id,j.title,j.company,j.location,j.job_type,j.application_deadline FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.user_id=? ORDER BY a.applied_at DESC');
$s->bind_param('i',$uid);$s->execute();respond(['status'=>'success','applications'=>$s->get_result()->fetch_all(MYSQLI_ASSOC)]);

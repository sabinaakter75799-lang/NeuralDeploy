<?php
require_once __DIR__.'/../../includes/bootstrap.php';
$q=trim((string)($_GET['q']??$_GET['search']??'')); $type=trim((string)($_GET['type']??'')); $location=trim((string)($_GET['location']??''));
$sql="SELECT j.id,j.title,j.company,j.location,j.job_type,j.category,j.description,j.salary,j.application_deadline,j.created_at FROM jobs j WHERE j.status='active' AND (j.application_deadline IS NULL OR j.application_deadline>=CURDATE())";
$params=[]; $types='';
if($q!==''){ $sql.=' AND (j.title LIKE ? OR j.company LIKE ? OR j.location LIKE ? OR j.category LIKE ? OR j.description LIKE ?)'; $v="%$q%"; array_push($params,$v,$v,$v,$v,$v); $types.='sssss'; }
if($type!==''){ $sql.=' AND j.job_type=?'; $params[]=$type; $types.='s'; }
if($location!==''){ $sql.=' AND j.location LIKE ?'; $params[]="%$location%"; $types.='s'; }
$sql.=' ORDER BY j.created_at DESC'; $s=$conn->prepare($sql); if($params)$s->bind_param($types,...$params); $s->execute();
respond(['status'=>'success','jobs'=>$s->get_result()->fetch_all(MYSQLI_ASSOC)]);

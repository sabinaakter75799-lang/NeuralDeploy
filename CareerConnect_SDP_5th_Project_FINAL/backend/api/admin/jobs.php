<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);$r=$conn->query('SELECT j.id,j.title,j.company,j.location,j.job_type,j.status,j.created_at,u.full_name AS employer_name FROM jobs j LEFT JOIN users u ON u.id=j.employer_id ORDER BY j.created_at DESC');respond(['status'=>'success','jobs'=>$r->fetch_all(MYSQLI_ASSOC)]);

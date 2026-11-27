<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);method_is('POST');$d=request_data();$id=(int)($d['job_id']??0);if($id<1)respond(['status'=>'error','message'=>'Select a valid job.'],422);$s=$conn->prepare("UPDATE jobs SET status='closed' WHERE id=?");$s->bind_param('i',$id);$s->execute();respond(['status'=>'success','message'=>'Job closed.']);

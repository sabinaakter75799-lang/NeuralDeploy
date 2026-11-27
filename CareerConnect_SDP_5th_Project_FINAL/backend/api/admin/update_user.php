<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);method_is('POST');$d=request_data();$id=(int)($d['user_id']??0);$role=(string)($d['role']??'');$status=(string)($d['status']??'active');
if($id<1||!in_array($role,['student','job_seeker','employer','admin'],true)||!in_array($status,['active','blocked'],true))respond(['status'=>'error','message'=>'Invalid user information.'],422);
if($id===(int)$_SESSION['user_id'] && ($role!=='admin'||$status!=='active'))respond(['status'=>'error','message'=>'You cannot remove or block your own admin access.'],422);
$s=$conn->prepare('UPDATE users SET role=?,status=? WHERE id=?');$s->bind_param('ssi',$role,$status,$id);$s->execute();respond(['status'=>'success','message'=>'User updated successfully.']);

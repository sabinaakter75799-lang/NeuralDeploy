<?php
require_once __DIR__.'/../../includes/bootstrap.php';
$adminId=require_role(['admin']); method_is('POST'); $d=request_data(); $id=(int)($d['user_id']??0);
if($id<1)respond(['status'=>'error','message'=>'Invalid user.'],422);
if($id===$adminId)respond(['status'=>'error','message'=>'You cannot delete your own admin account.'],422);
$s=$conn->prepare("SELECT role FROM users WHERE id=?");$s->bind_param('i',$id);$s->execute();$u=$s->get_result()->fetch_assoc();if(!$u)respond(['status'=>'error','message'=>'User not found.'],404);
// Remove the user's CV file before cascading database deletion.
$c=$conn->prepare('SELECT stored_name FROM user_cvs WHERE user_id=?');$c->bind_param('i',$id);$c->execute();$cv=$c->get_result()->fetch_assoc();
$conn->begin_transaction();try{$x=$conn->prepare('DELETE FROM users WHERE id=?');$x->bind_param('i',$id);$x->execute();$conn->commit();if($cv){$f=__DIR__.'/../../../uploads/cv/'.basename($cv['stored_name']);if(is_file($f))@unlink($f);}respond(['status'=>'success','message'=>'User and related records deleted.']);}catch(Throwable $e){$conn->rollback();respond(['status'=>'error','message'=>'User could not be deleted.'],500);}
?>
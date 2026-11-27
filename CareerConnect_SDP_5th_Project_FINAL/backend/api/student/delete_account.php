<?php
require_once __DIR__.'/../../includes/bootstrap.php';$uid=require_login();method_is('POST');$d=request_data();
if(empty($d['confirm'])||$d['confirm']!=='DELETE')respond(['status'=>'error','message'=>'Type DELETE to confirm account removal.'],422);
$c=$conn->prepare('SELECT stored_name FROM user_cvs WHERE user_id=?');$c->bind_param('i',$uid);$c->execute();$cv=$c->get_result()->fetch_assoc();
$x=$conn->prepare('DELETE FROM users WHERE id=?');$x->bind_param('i',$uid);$x->execute();if($cv){$f=__DIR__.'/../../../uploads/cv/'.basename($cv['stored_name']);if(is_file($f))@unlink($f);}$_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy();respond(['status'=>'success','message'=>'Your account and related records were deleted.']);
?>
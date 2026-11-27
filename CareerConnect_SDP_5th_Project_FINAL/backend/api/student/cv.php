<?php
require_once __DIR__.'/../../includes/bootstrap.php';
$uid=require_role(['student','job_seeker']);
if(($_SERVER['REQUEST_METHOD']??'GET')==='DELETE'){
 $old=$conn->prepare('SELECT stored_name FROM user_cvs WHERE user_id=?');$old->bind_param('i',$uid);$old->execute();$cv=$old->get_result()->fetch_assoc();
 if(!$cv)respond(['status'=>'error','message'=>'No CV is currently uploaded.'],404);
 $del=$conn->prepare('DELETE FROM user_cvs WHERE user_id=?');$del->bind_param('i',$uid);$del->execute();
 $path=__DIR__.'/../../../uploads/cv/'.basename($cv['stored_name']);if(is_file($path))@unlink($path);
 respond(['status'=>'success','message'=>'CV and its database record deleted successfully.']);
}
if(($_SERVER['REQUEST_METHOD']??'GET')==='GET'){
 $s=$conn->prepare('SELECT original_name,uploaded_at FROM user_cvs WHERE user_id=?');$s->bind_param('i',$uid);$s->execute();$cv=$s->get_result()->fetch_assoc();respond(['status'=>'success','cv'=>$cv]);
}
method_is('POST');
if(empty($_FILES['cv'])||$_FILES['cv']['error']!==UPLOAD_ERR_OK)respond(['status'=>'error','message'=>'Choose a CV file to upload.'],422);
$f=$_FILES['cv']; if($f['size']>5*1024*1024)respond(['status'=>'error','message'=>'Maximum CV size is 5 MB.'],422);
$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));if(!in_array($ext,['pdf','doc','docx'],true))respond(['status'=>'error','message'=>'Only PDF, DOC or DOCX files are allowed.'],422);
$dir=__DIR__.'/../../../uploads/cv/';if(!is_dir($dir)&&!mkdir($dir,0775,true))respond(['status'=>'error','message'=>'Could not create CV upload folder.'],500);
$stored='cv_'.$uid.'_'.bin2hex(random_bytes(8)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],$dir.$stored))respond(['status'=>'error','message'=>'CV upload failed.'],500);
$old=$conn->prepare('SELECT stored_name FROM user_cvs WHERE user_id=?');$old->bind_param('i',$uid);$old->execute();$prev=$old->get_result()->fetch_assoc();
$s=$conn->prepare('INSERT INTO user_cvs(user_id,original_name,stored_name) VALUES(?,?,?) ON DUPLICATE KEY UPDATE original_name=VALUES(original_name),stored_name=VALUES(stored_name),uploaded_at=CURRENT_TIMESTAMP');$s->bind_param('iss',$uid,$f['name'],$stored);$s->execute();if($prev&&is_file($dir.$prev['stored_name']))@unlink($dir.$prev['stored_name']);respond(['status'=>'success','message'=>'CV uploaded successfully.']);
?>
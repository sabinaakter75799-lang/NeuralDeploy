<?php
require_once __DIR__.'/../../includes/bootstrap.php'; $eid=require_role(['employer','admin']); method_is('POST'); $d=request_data();
$title=trim((string)($d['title']??''));$company=trim((string)($d['company']??''));$location=trim((string)($d['location']??''));$type=trim((string)($d['job_type']??'Full-time'));$category=trim((string)($d['category']??''));$description=trim((string)($d['description']??''));$salary=trim((string)($d['salary']??''));$deadline=trim((string)($d['application_deadline']??''));
if($title===''||$company===''||$description==='')respond(['status'=>'error','message'=>'Job title, company and description are required.'],422);
if(!in_array($type,['Full-time','Part-time','Internship','Remote','Contract'],true))respond(['status'=>'error','message'=>'Select a valid job type.'],422);
if($deadline!=='' && !preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$deadline))respond(['status'=>'error','message'=>'Invalid application deadline.'],422);
$deadlineValue=$deadline!==''?$deadline:null;
$s=$conn->prepare('INSERT INTO jobs(employer_id,title,company,location,job_type,category,description,salary,application_deadline) VALUES(?,?,?,?,?,?,?,?,?)');
$s->bind_param('issssssss',$eid,$title,$company,$location,$type,$category,$description,$salary,$deadlineValue);$s->execute();respond(['status'=>'success','message'=>'Job posted successfully.','job_id'=>$s->insert_id],201);

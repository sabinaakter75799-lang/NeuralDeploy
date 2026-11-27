<?php
require_once __DIR__.'/../../includes/bootstrap.php';require_role(['admin']);
function count_rows(mysqli $conn,string $sql):int{$r=$conn->query($sql)->fetch_row();return (int)$r[0];}
respond(['status'=>'success','users'=>count_rows($conn,'SELECT COUNT(*) FROM users'),'students'=>count_rows($conn,"SELECT COUNT(*) FROM users WHERE role='student'"),'job_seekers'=>count_rows($conn,"SELECT COUNT(*) FROM users WHERE role='job_seeker'"),'employers'=>count_rows($conn,"SELECT COUNT(*) FROM users WHERE role='employer'"),'jobs'=>count_rows($conn,'SELECT COUNT(*) FROM jobs'),'applications'=>count_rows($conn,'SELECT COUNT(*) FROM applications')]);

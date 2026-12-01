<?php
require '../config.php';
require_role('admin');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="focusmate_users.csv"');

$out=fopen('php://output','w');

fputcsv($out,['ID','Name','Email','Role','Active','Approved']);

foreach(read_json(USERS_FILE) as $u)
    fputcsv($out,[
        $u['id'],
        $u['name'],
        $u['email'],
        $u['role']??'student',
        ($u['active']??true)?'Yes':'No',
        ($u['approved']??false)?'Yes':'No'
    ]);

fclose($out);
<?php
require __DIR__ . '/../../src/bootstrap.php';
requirePost();
$s=validateSubscription(input()['subscription'] ?? null);
$count=updateSubscriptions(function (&$all) use ($s) {
    foreach($all as $i=>$old) if(($old['endpoint']??'')===$s['endpoint']) { $all[$i]=$s; return count($all); }
    $all[]=$s; return count($all);
});
jsonResponse(['ok'=>true,'count'=>$count]);

<?php
require __DIR__ . '/../../src/bootstrap.php';
requirePost();
$s=validateSubscription(input()['subscription'] ?? null);
$count=updateSubscriptions(function (&$all) use ($s) {
    $all=array_values(array_filter($all, fn($v)=>($v['endpoint']??'')!==$s['endpoint']));
    return count($all);
});
jsonResponse(['ok'=>true,'count'=>$count]);

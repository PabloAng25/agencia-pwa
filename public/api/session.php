<?php
require __DIR__ . '/../../src/bootstrap.php';
jsonResponse(['csrf'=>$_SESSION['csrf']]);

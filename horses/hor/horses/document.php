<?php
declare(strict_types=1);
require __DIR__.'/includes/auth_check.php';
(new \Horses\Controllers\DocumentController())->serve($currentUser);

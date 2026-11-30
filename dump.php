<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$k = $app->make(Illuminate\Contracts\Http\Kernel::class);
$r = $k->handle(Illuminate\Http\Request::create('/services/cloud-infrastructure-managed-hosting', 'GET'));
file_put_contents('test_dump.html', $r->getContent());
echo "Dumped " . strlen($r->getContent()) . " bytes\n";

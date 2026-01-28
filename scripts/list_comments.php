<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
$rows = DB::table('comments')->get();
if(!$rows->count()){ echo "No comments\n"; exit; }
foreach($rows as $r){ echo "$r->id | post:$r->post_id | user:$r->user_id | $r->content\n"; }

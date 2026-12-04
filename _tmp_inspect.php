<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'DB='.config('database.default').PHP_EOL;
echo '--- categories ---'.PHP_EOL;

foreach (\App\Models\EvaluationCategory::withCount(['services', 'evaluations'])->orderBy('id')->get() as $c) {
    echo $c->id.' | '.$c->name.' | services='.$c->services_count.' | evals='.$c->evaluations_count.PHP_EOL;
}

echo '--- staff assignments ---'.PHP_EOL;

foreach (\App\Models\User::whereNotNull('assigned_category_id')->get() as $u) {
    echo $u->id.' | '.$u->email.' | '.(optional($u->assignedCategory)->name ?? '??').PHP_EOL;
}

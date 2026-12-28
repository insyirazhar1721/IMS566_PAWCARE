<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('pawcare:prepare', function () {
    if (!app()->environment('local') || config('database.default') !== 'mysql') return;
    $c=config('database.connections.mysql');
    if (!in_array($c['host'],['127.0.0.1','localhost']) || $c['database']!=='pawcare_final') return;
    $pdo=new PDO('mysql:host='.$c['host'].';port='.$c['port'].';charset=utf8mb4',$c['username'],$c['password']);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `pawcare_final` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $this->info('Local database ready.');
});

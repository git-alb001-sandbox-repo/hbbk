<?php

use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\MembershipController;
use Illuminate\Support\Facades\Route;

Route::statamic('/', 'default', ['load' => '/index']);
Route::get('/index', fn () => redirect()->to('/', 301));
Route::get('/index.php', fn () => redirect()->to('/', 301));

Route::any('/contact-form.php', ContactFormController::class);
Route::any('/mitglied-werden.php', MembershipController::class);
Route::post('/mitglied-werden', MembershipController::class);

foreach ([
    'begegnung', 'beratung', 'bibliothek', 'bildung', 'esoterik', 'ethik',
    'extremismus', 'events', 'kritisches-denken', 'lebenssinn', 'okkultismus',
    'pseudomedizin', 'pseudopaedagogik', 'pseudowissenschaft', 'religion',
    'sekten', 'spiritualitaet', 'stellen', 'team', 'themen', 'touren',
    'verschwoerungsideologie', 'werte',
] as $slug) {
    Route::get("/$slug.php", fn () => redirect()->to("/$slug", 301));
}

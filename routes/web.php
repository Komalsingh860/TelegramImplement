<?php

use Illuminate\Support\Facades\Route;
use Telegram\Bot\Laravel\Facades\Telegram;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-message', function () {
    $chatId = '1433114942'; // Your actual chat ID
    $message = 'Hello, Komal! This is a message from Laravel10.';

    try {
        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
        ]);
        return 'Message sent!';
    } catch (\Telegram\Bot\Exceptions\TelegramResponseException $e) {
        return 'Error: ' . $e->getMessage();
    }
});



Route::get('/get-updates', function () {
$updates = Telegram::getUpdates();
return $updates;
});



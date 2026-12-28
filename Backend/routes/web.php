<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', config('app.frontend_url', 'http://localhost:5173'));

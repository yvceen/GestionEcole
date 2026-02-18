<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\DirectorOnly;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // âœ… Register middleware aliases Ù‡Ù†Ø§
        $middleware->alias([
            'director' => \App\Http\Middleware\DirectorOnly::class,
            'super_admin' => \App\Http\Middleware\SuperAdmin::class,
            'parent'      => \App\Http\Middleware\ParentOnly::class,   // âœ… Ø²ÙŠØ¯ Ù‡Ø§Ø¯ÙŠ
            'admin' => \App\Http\Middleware\AdminOnly::class,
            'teacher' => \App\Http\Middleware\TeacherOnly::class,
            'student' => \App\Http\Middleware\StudentOnly::class,
        ]);

        // âœ… Web middleware stack
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\SetCurrentSchool::class,
            
        ]);

        // (Ø§Ø®ØªÙŠØ§Ø±ÙŠ) API stack Ø¥Ù„Ø§ ÙƒØ§Ù† Ø¹Ù†Ø¯Ùƒ routes/api.php
        // $middleware->api(append: [
        //     \App\Http\Middleware\SetCurrentSchool::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();

    

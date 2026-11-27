<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
    // Visiteur non connecté qui tente d'ouvrir l'admin : vers la page de connexion
    $middleware->redirectGuestsTo(fn () => route('admin.login'));
    // Admin déjà connecté qui ouvre la page de connexion : vers le tableau de bord
    $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
})
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

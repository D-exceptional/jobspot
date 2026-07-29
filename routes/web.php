<?php

// Import controllers
use App\Http\Controllers\{
    HomeController,
    ProfileController,
    JobController,
    PostController,
};

$router->web(function ($router) {

    $router->get('/', [
        HomeController::class,
        'index'
    ]);

});

$router->web(function ($router) {

    $router->get('/u/{username}', [
        ProfileController::class,
        'show'
    ]);

});

$router->web(function ($router) {

    $router->get('/jobs/{slug}', [
        JobController::class,
        'show'
    ]);
    
});

$router->web(function ($router) {

    $router->get('/post/{id}', [
        PostController::class,
        'show'
    ]);

});
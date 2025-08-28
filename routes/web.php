<?php

/** @var \Laravel\Lumen\Routing\Router $router */

use App\Http\Controllers\BorrowController;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('register', 'AuthController@register');
    $router->post('login', 'AuthController@login');
});

$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->get('me', 'AuthController@me');

    $router->put('profile', 'UserController@update');

    $router->get('books', 'BookController@index');
    $router->post('books', 'BookController@store');
    $router->get('books/{id}', 'BookController@show');
    $router->put('books/{id}', 'BookController@update');
    $router->delete('books/{id}', 'BookController@destroy');

    $router->post('borrows', 'BorrowController@store');
    $router->put('borrows/{id}', 'BorrowController@update');
});

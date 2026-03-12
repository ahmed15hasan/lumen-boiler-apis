<?php

/** @var \Laravel\Lumen\Routing\Router $router */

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

// API Routes
$router->group(['prefix' => 'api'], function () use ($router) {
    // Authentication routes (public)
    $router->group(['prefix' => 'auth'], function () use ($router) {
        $router->post('register', 'AuthController@register');
        $router->post('signup', 'AuthController@signup');
        $router->post('login', 'AuthController@login');
        
        // Protected auth routes
        
    });

    // Product CRUD routes (protected with auth middleware)
    $router->group(['middleware' => 'auth'], function () use ($router) {
        $router->get('products', 'ProductController@index');
        $router->post('products', 'ProductController@store');
        $router->get('products/{id}', 'ProductController@show');
        $router->put('products/{id}', 'ProductController@update');
        $router->delete('products/{id}', 'ProductController@destroy');


        $router->post('logout', ['middleware' => 'auth', 'uses' => 'AuthController@logout']);
        $router->post('refresh', ['middleware' => 'auth', 'uses' => 'AuthController@refresh']);
        $router->get('me', ['middleware' => 'auth', 'uses' => 'AuthController@me']);
    });

    // ACL routes (protected with auth and admin middleware)
    $router->group(['middleware' => ['auth', 'admin']], function () use ($router) {
        // Role routes
        $router->get('roles', 'RoleController@index');
        $router->post('roles', 'RoleController@store');
        $router->get('roles/{id}', 'RoleController@show');
        $router->put('roles/{id}', 'RoleController@update');
        $router->delete('roles/{id}', 'RoleController@destroy');

        // Module routes
        $router->get('modules', 'ModuleController@index');
        $router->post('modules', 'ModuleController@store');
        $router->get('modules/{id}', 'ModuleController@show');
        $router->put('modules/{id}', 'ModuleController@update');
        $router->delete('modules/{id}', 'ModuleController@destroy');

        // Permission routes
        $router->get('permissions', 'PermissionController@index');
        $router->post('permissions', 'PermissionController@store');
        $router->get('permissions/{id}', 'PermissionController@show');
        $router->put('permissions/{id}', 'PermissionController@update');
        $router->delete('permissions/{id}', 'PermissionController@destroy');

        // User-Role Management routes (Admin only)
        $router->get('users', 'UserRoleController@index');
        $router->get('users/{id}', 'UserRoleController@show');
        $router->post('users/{id}/assign-role', 'UserRoleController@assignRole');
        $router->delete('users/{id}/remove-role', 'UserRoleController@removeRole');
        $router->get('users/by-role/{roleId}', 'UserRoleController@getUsersByRole');
    });
});

<?php
/** @var Router $router */

/* -------------------- Storefront -------------------- */
$router->get('/',                 'HomeController@index');
$router->post('/newsletter',      'HomeController@newsletter');

$router->get('/shop',             'ShopController@index');
$router->get('/collection/{slug}','ShopController@collection');
$router->get('/search',           'ShopController@search');

$router->get('/product/{slug}',   'ProductController@show');

$router->get('/cart',             'CartController@index');
$router->post('/cart/add',        'CartController@add');
$router->post('/cart/update',     'CartController@update');
$router->post('/cart/remove',     'CartController@remove');

$router->get('/checkout',         'CheckoutController@index');
$router->post('/checkout',        'CheckoutController@place');
$router->get('/order/{ref}',      'CheckoutController@confirmation');

$router->get('/login',            'AccountController@loginForm');
$router->post('/login',           'AccountController@login');
$router->get('/register',         'AccountController@registerForm');
$router->post('/register',        'AccountController@register');
$router->get('/logout',           'AccountController@logout');
$router->get('/account',          'AccountController@dashboard');
$router->get('/account/orders',   'AccountController@orders');

$router->get('/page/{slug}',      'PageController@show');
$router->post('/contact',         'PageController@contact');

/* -------------------- Admin -------------------- */
$router->get('/admin',                    'Admin\AuthController@redirect');
$router->get('/admin/login',              'Admin\AuthController@loginForm');
$router->post('/admin/login',             'Admin\AuthController@login');
$router->get('/admin/logout',             'Admin\AuthController@logout');

$router->get('/admin/dashboard',          'Admin\DashboardController@index');

$router->get('/admin/products',           'Admin\ProductsController@index');
$router->get('/admin/products/create',    'Admin\ProductsController@create');
$router->post('/admin/products/store',    'Admin\ProductsController@store');
$router->get('/admin/products/edit/{id}', 'Admin\ProductsController@edit');
$router->post('/admin/products/update/{id}','Admin\ProductsController@update');
$router->post('/admin/products/delete/{id}','Admin\ProductsController@delete');

$router->get('/admin/categories',         'Admin\CategoriesController@index');
$router->post('/admin/categories/store',  'Admin\CategoriesController@store');
$router->post('/admin/categories/delete/{id}','Admin\CategoriesController@delete');

$router->get('/admin/orders',             'Admin\OrdersController@index');
$router->get('/admin/orders/view/{id}',   'Admin\OrdersController@view');
$router->post('/admin/orders/status/{id}','Admin\OrdersController@updateStatus');

$router->get('/admin/customers',          'Admin\CustomersController@index');

$router->get('/admin/settings',           'Admin\SettingsController@index');
$router->post('/admin/settings',          'Admin\SettingsController@save');

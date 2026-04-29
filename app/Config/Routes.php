<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
// $routes->get('/hello1/(:any)', 'Welcome::index/$1');
// // $routes->get('/hello2', 'Welcome::about');

// // $routes->get('home','Project::index');
// // $routes->get('about','Project::about');
// // $routes->get('service','Project::services');


// // $routes->get('home','Project::home');
// // $routes->get('about','Project::about');


// // $routes->get('users','Testdb::index');
// // $routes->get('users/create','Testdb::create');
// // $routes->post('users/create','Testdb::save');

// //crud
$routes->get('todo','Todo::index'); //show or read data
$routes->post('edit','Todo::update'); //update data
$routes->post('store','Todo::store'); // store or create
$routes->get('remove/(:any)','Todo::delete/$1'); // delete data



// // Dashboard Project in Codeigniter
// // $routes->get('dashboard','Dashboard_Controller::index');


// // $routes->get('/','Abhishek::adnan');
// // $routes->get('sanjeev123/(:any)/(:any)/(:any)','Abhishek::kunal/$1/$2/$3');


// //class tut crud
$routes->get('tutTodo','TutTodo::index'); //show or read data
$routes->get('tutAdd','TutTodo::sform'); // get from and show form
$routes->post('tutAdd','TutTodo::create'); // store or create
$routes->get('delete/(:any)','TutTodo::delete/$1'); // delete data
$routes->get('edit/(:any)','TutTodo::edit/$1'); // edit data
$routes->post('tutEdit/(:any)','TutTodo::update/$1'); // update data
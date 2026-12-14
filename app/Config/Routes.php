<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('projects', 'Portfolio::projects');
$routes->get('school', 'Portfolio::school');
$routes->get('developers', 'Portfolio::developers');

$routes->get('contact', 'Portfolio::contact');
$routes->post('contact', 'Portfolio::submitContact');
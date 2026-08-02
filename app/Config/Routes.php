<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Site::index');
$routes->get('sitemap.xml', 'Site::sitemap');
$routes->get('(:any)', 'Site::page/$1');

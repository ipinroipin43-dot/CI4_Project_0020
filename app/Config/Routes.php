<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Mahasiswa::dashboard');
$routes->get('profil', 'Mahasiswa::profil');

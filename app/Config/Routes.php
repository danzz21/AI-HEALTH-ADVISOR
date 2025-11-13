<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::register');
$routes->get('/logout', 'Auth::logout');

// Protected Routes (MANUAL AUTH CHECK - NO FILTER)
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/dashboard/chart-data', 'Dashboard::getChartData');
$routes->get('/health/create', 'HealthRecord::create');
$routes->post('/health/create', 'HealthRecord::create');
$routes->get('/health/history', 'HealthRecord::history');
$routes->get('/ai-advisor', 'AIAdvisor::index');
$routes->post('/ai-advisor/analyze', 'AIAdvisor::analyzeHealth');
$routes->get('/chatbot', 'Chatbot::index');
$routes->post('/chatbot/send', 'Chatbot::sendMessage');
$routes->get('/chatbot/history', 'Chatbot::getConversationHistory');
$routes->get('/profile', 'Profile::index');
$routes->post('/profile/update', 'Profile::update');

$routes->get('/debug/logs', 'Debug::logs');
$routes->get('/debug/test', 'Debug::test');

$routes->get('/testallapis', 'Testallapis::index');
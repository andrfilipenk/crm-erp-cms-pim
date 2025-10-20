<?php

/**
 * Application Routes
 * 
 * Define all application routes here
 */

use Core\Router;

// Home route
Router::get('/', function() {
    return view('welcome');
});

// API routes
Router::group(['prefix' => 'api/v1'], function() {
    
    // Public API routes
    Router::get('/health', function() {
        return [
            'status' => 'ok',
            'timestamp' => now(),
            'version' => '1.0.0',
        ];
    });
    
    // Protected API routes (will add auth middleware later)
    Router::group(['middleware' => ['auth']], function() {
        // User routes
        Router::get('/user', function() {
            return ['message' => 'User endpoint'];
        });
    });
});

// Workflow Designer Routes
Router::get('/workflow-designer', 'App\Controllers\WorkflowDesignerController@index');

// Workflow Designer API Routes
Router::group(['prefix' => 'api/workflow-designer'], function() {
    Router::get('/step-types', 'App\Controllers\WorkflowDesignerController@getStepTypes');
    Router::get('/list', 'App\Controllers\WorkflowDesignerController@listWorkflows');
    Router::get('/get/{id}', 'App\Controllers\WorkflowDesignerController@getWorkflow');
    Router::post('/save', 'App\Controllers\WorkflowDesignerController@saveWorkflow');
    Router::post('/validate', 'App\Controllers\WorkflowDesignerController@validateWorkflow');
    Router::delete('/delete/{id}', 'App\Controllers\WorkflowDesignerController@deleteWorkflow');
});

// Example resource routes (uncomment when controllers are ready)
// Router::resource('users', App\Controllers\UserController::class);

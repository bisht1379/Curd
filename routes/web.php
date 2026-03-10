<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/','MainController@login' );
Route::any('/employee-add', 'Employee@employee_add');
Route::any('/employee-list', 'Employee@employee_list');
Route::any('/employee-edit', 'Employee@employee_edit');
Route::any('/employee-edit-store', 'Employee@employee_edit_store');
Route::any('/employee-delete', 'Employee@employee_detete');


Route::any('/login', 'MainController@login');
Route::any('/register', 'MainController@register');
Route::any('/user-dashboard', 'MainController@user_dashboard');
Route::any('/logout', 'MainController@logout');
Route::any('/pdfview', 'ItemController@pdfview');
Route::any('/download', 'ItemController@download');
Route::any('/pdfjs', 'ItemController@pdfjs');
Route::any('/upload', 'Upload_ctrl@upload_file');
Route::any('/file-delete', 'Upload_ctrl@file_delete');


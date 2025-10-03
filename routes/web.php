<?php

use Illuminate\Support\Facades\Route;

// Auth routes (mock)
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Onboarding
Route::get('/onboarding', function () {
    return view('onboarding.index');
})->name('onboarding');

// Home (placeholder)
Route::get('/home', function () {
    return view('home.index');
})->name('home');

// Income
Route::get('/income', function () {
    return view('income.index');
})->name('income.index');

Route::get('/income/create', function () {
    return view('income.create');
})->name('income.create');

Route::get('/income/{id}/edit', function ($id) {
    return view('income.edit', ['id' => $id]);
})->name('income.edit');

Route::get('/income/{id}', function ($id) {
    return view('income.show', ['id' => $id]);
})->name('income.show');

// Expense
Route::get('/expense', function () {
    return view('expense.index');
})->name('expense.index');

Route::get('/expense/create', function () {
    return view('expense.create');
})->name('expense.create');

Route::get('/expense/{id}/edit', function ($id) {
    return view('expense.edit', ['id' => $id]);
})->name('expense.edit');

Route::get('/expense/{id}', function ($id) {
    return view('expense.show', ['id' => $id]);
})->name('expense.show');

// Categories
Route::get('/categories', function () {
    return view('categories.index');
})->name('categories.index');

Route::get('/categories/create', function () {
    return view('categories.create');
})->name('categories.create');

Route::get('/categories/{id}/edit', function ($id) {
    return view('categories.edit', ['id' => $id]);
})->name('categories.edit');

// Debts
Route::get('/debts', function () {
    return view('debts.index');
})->name('debts.index');

Route::get('/debts/create', function () {
    return view('debts.create');
})->name('debts.create');

Route::get('/debts/{id}', function ($id) {
    return view('debts.show', ['id' => $id]);
})->name('debts.show');

Route::get('/debts/{id}/edit', function ($id) {
    return view('debts.edit', ['id' => $id]);
})->name('debts.edit');

// Lends
Route::get('/lends', function () {
    return view('lends.index');
})->name('lends.index');

Route::get('/lends/create', function () {
    return view('lends.create');
})->name('lends.create');

Route::get('/lends/{id}/edit', function ($id) {
    return view('lends.edit', ['id' => $id]);
})->name('lends.edit');

Route::get('/lends/{id}', function ($id) {
    return view('lends.show', ['id' => $id]);
})->name('lends.show');

// AI Chat (placeholder)
Route::get('/ai', function () {
    return view('ai.index');
})->name('ai.index');

// Profile (placeholder)
Route::get('/profile', function () {
    return view('profile.index');
})->name('profile.index');

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Test;

class DashboardController extends Controller
{
    
public function index()
{
    $totalProducts = Product::count();
    $totalTests = Test::count();
    $passedTests = Test::where('status', 'Passed')->count();
    $failedTests = Test::where('status', 'Failed')->count();
    $pendingTests = Test::where('status', 'Pending')->count();

    // 👉 New CPRI counts
    $cpriApproved = Test::where('cpri_status', 'Approved')->count();
    $cpriRejected = Test::where('cpri_status', 'Rejected')->count();
    $cpriPending = Test::where('cpri_status', 'Pending')->count();

    $recentTests = Test::with('product')->latest()->take(5)->get();

    return view('dashboard', compact(
        'totalProducts',
        'totalTests',
        'passedTests',
        'failedTests',
        'pendingTests',
        'cpriApproved',
        'cpriRejected',
        'cpriPending',
        'recentTests'
    ));
}}

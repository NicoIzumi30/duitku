<?php

namespace App\Http\Controllers;

use App\Actions\Dashboard\GetDashboardDataAction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private GetDashboardDataAction $getDashboardDataAction
    ) {}

    /**
     * Display the dashboard.
     */
    public function index()
    {
        $data = $this->getDashboardDataAction->execute(Auth::user());

        return view('home.index', $data);
    }
}


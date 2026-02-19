<?php

namespace Erp\Core\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('core::dashboard'); // module view namespace
    }
}

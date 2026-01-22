<?php

namespace App\Modules\Organization\Controllers;

use Illuminate\Routing\Controller;
use App\Modules\Organization\Services\StaffService;

class StaffController extends Controller
{
    protected $service;

    public function __construct(StaffService $service)
    {
        $this->middleware('auth:org');
        $this->service = $service;
    }

    public function index()
    {
        $staff = $this->service->listStaff();
        return view('org.staff.index', compact('staff'));
    }
}

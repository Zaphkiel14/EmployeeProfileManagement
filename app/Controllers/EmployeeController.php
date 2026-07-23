<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeeController extends BaseController
{
    public function index()
    {

        $data = [
            'title' => ' PISMU | Dashboard',
            'page' => 'Dashboard',

        ];

        return view('pages/dashboard', $data);
    }
    public function manage()
    {
        $data = [
            'title' => ' | Manage Employee',
            'page' => 'Manage Employee',

        ];
        return view('pages/manage-employee', $data);
    }
}

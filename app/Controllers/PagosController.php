<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
/**
 * @property \CodeIgniter\HTTP\IncomingRequest $request
 */

class PagosController extends ResourceController
{
    public function index(): string
    {
        return view('layouts/innerHeader') 
            . view('pagosView');
    }
}

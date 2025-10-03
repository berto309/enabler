<?php

namespace Enabler\Domain\Marketing\Controllers;

use Inertia\Response;
use App\Http\Controllers\Controller;

class RegisterCustomerController extends Controller
{

    public function index(): Response
    {
        return inertia('Marketing/Register');
    }

}

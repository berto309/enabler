<?php declare(strict_types=1);

namespace Enabler\Domain\Auth\EnablerSSO\Controllers;

use Inertia\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Login extends Controller
{
    public function __invoke(Request $request): Response
    {
        return inertia('Auth/EnablerSSO/Login', [
            'customer_id' => $request->get('customer_id'),
            'to' => $request->get('to'),
        ]);
    }
}

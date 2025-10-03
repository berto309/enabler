<?php declare(strict_types=1);

namespace Enabler\Domain\Auth\EnablerSSO\Controllers;

use Inertia\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Reset extends Controller
{
    public function __invoke(string $token, Request $request): Response
    {
        return inertia('Auth/EnablerSSO/Reset', [
            'token' => $token,
            'customer_id' => $request->query('customer_id'),
            'email' => $request->query('email')
        ]);
    }
}

<?php declare(strict_types=1);

namespace Enabler\Domain\Auth\EnablerSSO\Controllers;

use Inertia\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class Forgot extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        return inertia('Auth/EnablerSSO/Forgot', [
            'to' => $request->query('to'),
            'customer_id' => $request->query('customer_id'),
        ]);
    }
}

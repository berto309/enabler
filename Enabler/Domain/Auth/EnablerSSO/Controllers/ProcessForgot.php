<?php declare(strict_types=1);

namespace Enabler\Domain\Auth\EnablerSSO\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;

class ProcessForgot extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate($this->rules());

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    :  back()->withErrors(__($status));

    }

    private function rules(): array
    {
        return [
            'email' => ['required', 'email'],
        ];
    }
}

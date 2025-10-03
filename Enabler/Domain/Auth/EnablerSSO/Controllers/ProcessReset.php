<?php declare(strict_types=1);

namespace Enabler\Domain\Auth\EnablerSSO\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Enabler\Domain\Member\Models\Member;
use Illuminate\Support\Facades\Password;
use App\Actions\Fortify\PasswordValidationRules;
use Illuminate\Auth\Events\PasswordReset;

class ProcessReset extends Controller
{

    public function __invoke(Request $request)
    {
        $request->validate($this->rules());

        $status = Password::reset(
            credentials: $request->only('email', 'password', 'password_confirmation', 'token'),
            callback: function(Member $member, $password) {
                $member->forceFill(attributes: [
                    'password' => Hash::make($password)
                ])->setRememberToken(value: Str::random(60));

                $member->save();

                event(new PasswordReset($member));
            }
        );

        return $status === Password::PASSWORD_RESET ?
                                        redirect()->route('enabler-sso.signin', ['customer_id' => $request->get('customer_id')])->with('status', __($status)) :
                                        back()->with(['alert' => [__($status)]]);

        // if (Member::canResetPassword($request->input('email'), $request->input('token'))) {
        //     Member::modelFactory()->resetPassword($request->input('email'), $request->input('password'));

        //     return redirect()->back('success', 'Your password has been reset');
        // } else {
        //     return redirect()->back('alert', 'Your tokken expired or Email invalid');
        // }

        // Member::manager()->removeResetToken($request->input('email'));
    }

    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'max:250',
                // 'regex:/[a-z]/',
                // 'regex:/[A-Z]/',
                // 'regex:/[0-9]/',
                // 'regex:/[\S]/',
            ]
        ];
    }
}

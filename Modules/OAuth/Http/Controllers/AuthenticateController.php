<?php

namespace Modules\OAuth\Http\Controllers;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Lang;
use Modules\OAuth\Http\Requests\ShowLogoutFormRequest;
use Modules\OAuth\Models\Passport\Client;
use Modules\OAuth\Models\Passport\Token;

class AuthenticateController extends Controller
{
    use AuthenticatesUsers;

    private $validator;

    public function username()
    {
        return 'username';
    }

    public function showLoginForm()
    {
        return view('oauth::login');
    }

    public function showLogoutForm(ShowLogoutFormRequest $request)
    {
        $client_id = $request->client_id;
        $redirect_uri = $request->redirect_uri;
        $access_token = $request->access_token;

        $previous_url = $request->previous_url?? url()->previous();

        return view('oauth::logout', compact(
            'client_id',
            'redirect_uri',
            'access_token',
            'previous_url'
        ));
    }

    protected function credentials(Request $request)
    {
        return [
            'Usuario' => $request->username,
            'password' => $request->password,
            'esActivo' => true,
        ];
    }

    protected function validateLogin(Request $request)
    {
        $this->validator = \Validator::make($request->all(), [
            $this->username() => 'required|string|exists:sigh.Empleados,Usuario',
            'password' => 'required|string|min:6',
        ]);

        if($this->validator->fails()){
            return redirect()->back()->withErrors($this->validator)->withInput();
        }
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        return redirect()->back()
                ->withInput($request->only('username', 'password', 'remember'))
                ->withErrors($this->validator);
    }

    protected function sendLockoutResponse(Request $request)
    {
        $seconds = $this->limiter()->availableIn(
            $this->throttleKey($request)
        );

        $errors = [
            $this->username() => [Lang::get('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ])],
        ];

        return redirect()->back()
                ->withInput($request->only('username', 'password', 'remember'))
                ->withErrors($errors)
                ;
    }

    protected function loggedOut(Request $request)
    {
        $this->revokeAccessToken($request);
        if($request->client_id && $request->redirect_uri) {
            return redirect($request->redirect_uri.'?process=signout');
        }
    }

    public function revokeAccessToken(Request $request)
    {
        $jwt = $request->access_token;
        if($jwt) {
            $payload = explode('.', $jwt)[1];
            $payload = base64_decode($payload);
            $payload = json_decode($payload, true);
            $accessToken = Token::find($payload['jti']);
            if($accessToken) {
                $accessToken->revoke();
            }
        }
    }
}

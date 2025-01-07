<?php

namespace App\Http\Controllers;

use App\Http\Requests\PassUserUpdateRequest;
use App\Models\Auditoria;
use App\User;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class AuthenticateController extends Controller
{

    use ThrottlesLogins;

    /**
     * Create a new login controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('throttle:3,1')->only('login');
    }

    public function login(Request $request)
    {
        if (!$user = User::where([['Usuario', $request->email], ['esActivo', true]])->first()) {
            return $this->sendFailedLoginResponse($request);
        }
        $this->attemptLogin($request, $user);

        if (Auth::check()) {
            //actualizar imagen del empleado
            // $user->empleado->syncImage();

            return $this->sendLoginResponse($request, $user);
        };

        return $this->sendFailedLoginResponse($request);
    }
    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request, $user)
    {
        if ($user->password == null) {
            $user->password = bcrypt(trim($user->DNI));
            $user->save();
        }

        Auth::attempt(['Usuario' => $request->email, 'password' => $request->password, 'esActivo' => true], $request->remember);
    }
    /**
     * Send the response after the user was authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    protected function sendLoginResponse(Request $request, $user)
    {
        $request->session()->regenerate();

        $previous_session = Auth::User()->session_id;
        if ($previous_session) {
            Session::getHandler()->destroy($previous_session);
        }

        Auth::user()->session_id = Session::getId();
        Auth::user()->save();
        //$token = Auth::user()->createToken('Laravel Password Grant Client')->plainTextToken;

        Auditoria::Registrar($user->IdEmpleado, 'Empleados', 'Logeo', $user->IdEmpleado);

        if(!env('MULTIPLE_LOGIN', false)){
            Auth::logoutOtherDevices($request->password, 'password');
        }

        // Create a new cookie instance
        $cookie = Cookie::make(
            'session',
            Session::getId(),
            config('session.lifetime'),
            config('session.path'),
            config('session.domain'),
            config('session.secure'),
            config('session.http_only')
        );

        // Add the cookie to the response
        $response = redirect(route('spa.index'));
        $response->withCookie($cookie);

        // Return the response
        return $response;
    }
    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        //
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }
    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        // throw ValidationException::withMessages([
        //     'email' => [trans('auth.failed')],
        // ]);
        return redirect()->back()
            ->withInput($request->only('email', 'remember','in','out'))
            ->withErrors([
                'email' => Lang::get('auth.failed'),
            ]);
    }
    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $user = Auth::User();

        Auditoria::Registrar($user->IdEmpleado, 'Empleados', 'LogOut', $user->IdEmpleado);

        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return $this->loggedOut($request) ?: redirect('/');
    }
    /**
     * update passwor to user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(PassUserUpdateRequest $request)
    {
        $session_id = Session::getId();
        // $user = User::where('session_id', $session_id)->first();
        $user = auth()->user();
        $user->password = bcrypt($request->pass);
        //dd($request->pass);
        $user->save();
        Auditoria::Registrar($user->IdEmpleado, 'Empleado', 'CambioPassword', $user->IdEmpleado);

        return ['status' => 200, 'message' => 'Actualizado con exito'];
    }
    public function me()
    {
        $state = Auth::check();
        return compact('state');
    }
}

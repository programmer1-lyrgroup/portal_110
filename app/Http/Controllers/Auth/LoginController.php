<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Admin\UserManagementModel as UserManagementModel;
use Auth;
use App\Models\User;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
	
    // https://www.codecheef.org/article/how-to-set-limit-login-attempts-in-laravel-7
	// Smc 2020-06-28
	//use protected property
	protected $maxAttempts = 3; // number of bad attempts user can make
	protected $decayMinutes = 5; // Default is 1
    
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
	
	
	public function username()
	{
	    return 'username';
	}

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
		// Log  Log in
		UserManagementModel::sp_login_create($request->username, $request->ip(), $request->header('User-Agent'),'IN');

        $user_id = $user->id;


        // Sanctum Authentication for GraphQL API
        // 02-26-2022
        $user = User::where('username', $request->username)->first();
        $plainTextToken = $user->createToken("web")->plainTextToken;

        $sanctum_keys = explode("|", $plainTextToken);
        $user = User::find($user_id);
        $user->update(['sanctum_key_id' => $sanctum_keys[0], 'sanctum_key_value' => $sanctum_keys[1]]);
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
		// Log  Log in
		UserManagementModel::sp_login_create(Auth::user()->username, $request->ip(), $request->header('User-Agent'),'OUT');
		
        $this->guard()->logout();

        $request->session()->flush();
        $request->session()->regenerate();

        return redirect('/');
    }

   /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendFailedLoginResponse(Request $request)
    {
		// Log Failed Log in
		UserManagementModel::sp_login_attemp_create($request->username, $request->ip(), $request->header('User-Agent'));
	
        $errors = [$this->username() => trans('auth.failed')];

        if ($request->expectsJson()) {
            return response()->json($errors, 422);
        }

        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors($errors);
    }

}

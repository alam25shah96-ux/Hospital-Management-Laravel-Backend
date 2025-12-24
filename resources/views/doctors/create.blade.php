amar jwt token create hoi, ami token niye login kori. pore middleware er 
vitore route dile react page e data show kore na.

tai ami apanake kisu information dilam aktu deken somossa kutai.amar header e 
keno jani token ase na.

nice dilam jwtMiddleware.php code

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    try {
        $user = JWTAuth::parseToken()->authenticate();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 401);
        }

    } catch (TokenExpiredException $e) {
        return response()->json(['error' => 'Token expired'], 401);
    } catch (TokenInvalidException $e) {
        return response()->json(['error' => 'Token invalid'], 401);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Token not found',
            'message' => $e->getMessage()
        ], 401);
    }

    return $next($request);
}

}



er nice raklam app.php file dekhun

<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt' => \App\Http\Middleware\JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();


    er nise raklam api.php route file


    <?php
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\UserController;





Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Route::get('/users', [UserController::class, 'index']);

// Route::middleware('auth:api')->group(function () {
//     Route::get('/user', [AuthController::class, 'user']);
// });

Route::middleware('jwt')->group(function () {
    
 Route::get('/users', [UserController::class, 'index']);
    
});

er nice raklam cors.php file dekhun

<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['http://localhost:5173'], 
   
    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];

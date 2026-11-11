<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

$httpKernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$user = User::where('email', 'budi@lms.test')->first();
Auth::login($user);
$request = Request::create('/courses/99999/quizzes', 'GET');
$request->setUserResolver(function () use ($user) {
    return $user;
});
try {
    $resp = $httpKernel->handle($request);
    echo $resp->getStatusCode().PHP_EOL;
} catch (ModelNotFoundException $e) {
    echo '404'.PHP_EOL;
} catch (HttpException $e) {
    echo $e->getStatusCode().PHP_EOL;
}

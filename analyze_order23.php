<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

$httpKernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$user = User::where("email","budi@lms.test")->first();
Auth::login($user);
$request = Request::create("/courses/99999/quizzes", "GET");
$request->setUserResolver(function() use ($user){ return $user; });
try {
    $resp = $httpKernel->handle($request);
    echo $resp->getStatusCode().PHP_EOL;
} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
    echo "404".PHP_EOL;
} catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
    echo $e->getStatusCode().PHP_EOL;
}

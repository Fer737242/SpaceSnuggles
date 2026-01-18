<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * This is the central route handler of the application.
 * It uses FastRoute to map URLs to controller methods.
 * * See the documentation for FastRoute for more information: https://github.com/nikic/FastRoute
 */

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

/**
 * Define the routes for the application. THIS IS THE ONLY are you may need to modify in this file
 */
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET', '/', ['App\Controllers\HomeController', 'index']);
    // User 
    $r->addRoute('GET', '/register', ['App\Controllers\UserController', 'register']);
    $r->addRoute('POST', '/register', ['App\Controllers\UserController', 'store']);
    $r->addRoute('GET', '/login', ['App\Controllers\UserController', 'login']);
    $r->addRoute('POST', '/login', ['App\Controllers\UserController', 'authenticate']);
    $r->addRoute('GET', '/logout', ['App\Controllers\UserController', 'logout']);
    $r->addRoute('POST', '/delete-account', ['App\Controllers\UserController', 'deleteAccount']);
    // Profiles
    $r->addRoute('GET', '/profile', ['App\Controllers\ProfileController', 'show']);
    $r->addRoute('POST', '/profile', ['App\Controllers\ProfileController', 'update']);
    // Browse 
    $r->addRoute('GET', '/browse', ['App\Controllers\BrowseController', 'index']);
    $r->addRoute('GET', '/view-profile/{id:\d+}', ['App\Controllers\BrowseController', 'viewAlien']);
    // All about matches
    $r->addRoute('POST', '/like/{id:\d+}', ['App\Controllers\LikeController', 'sendSignal']);
    $r->addRoute('POST', '/unlike/{id:\d+}', ['App\Controllers\LikeController', 'unlike']);
    $r->addRoute('GET', '/matches', ['App\Controllers\LikeController', 'myMatches']);
    // API Endpoints
    $r->addRoute('GET', '/api/matches', ['App\Controllers\ApiController', 'getMatches']);
    $r->addRoute('POST', '/api/like/{id:\d+}', ['App\Controllers\ApiController', 'postLike']);
    $r->addRoute('DELETE', '/api/unlike/{id:\d+}', ['App\Controllers\ApiController', 'deleteLike']);
    // Messags
    $r->addRoute('GET', '/messages', ['App\Controllers\MessageController', 'index']);
    $r->addRoute('GET', '/messages/{id:\d+}', ['App\Controllers\MessageController', 'chat']);
    $r->addRoute('POST', '/messages/{id:\d+}', ['App\Controllers\MessageController', 'send']);
});

/**
 * Get the request method and URI from the server variables and invoke the dispatcher.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Switch on the dispatcher result and call the appropriate controller method if found.
 */
switch ($routeInfo[0]) {
    // Handle not found routes
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo 'Not Found';
        break;

    // Handle routes that were invoked with the wrong HTTP method
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo 'Method Not Allowed';
        break;

    // Handle found routes
    case FastRoute\Dispatcher::FOUND:
        /**
         * $routeInfo contains the data about the matched route.
         * * $routeInfo[1] is the whatever we define as the third argument the `$r->addRoute` method.
         * For instance for: `$r->addRoute('GET', '/hello/{name}', ['App\Controllers\HelloController', 'greet']);`
         * $routeInfo[1] will be `['App\Controllers\HelloController', 'greet']`
         * * Hint: we can use class strings like `App\Controllers\HelloController` to create new instances of that class.
         * Hint: in PHP we can use a string to call a class method dynamically, like this: `$instance->$methodName($args);`
         */

        /**
         * $route[2] contains any dynamic parameters parsed from the URL.
         * For instance, if we add a route like:
         * $r->addRoute('GET', '/hello/{name}', ['App\Controllers\HelloController', 'greet']);
         * and the URL is `/hello/dan-the-man`, then `$routeInfo[2][name]` will be `dan-the-man`.
         */
        $class = $routeInfo[1][0];
        $method = $routeInfo[1][1];

        // DEPENDENCY INJECTION 
        if ($class === 'App\Controllers\ProfileController') {
            $repo = new \App\Repositories\ProfileRepository();
            $controller = new $class($repo);
        } elseif ($class === 'App\Controllers\LikeController') {
            $repo = new \App\Repositories\LikeRepository();
            $controller = new $class($repo);
        } elseif ($class === 'App\Controllers\MessageController') {

            // 1. Repo
            $msgRepo = new \App\Repositories\MessageRepository();

            // 2. Service (inject Repo)
            $msgService = new \App\Services\MessageService($msgRepo);

            // 3. Controller (inject Service)
            $controller = new $class($msgService);
        } elseif ($class === 'App\Controllers\UserController') {
            $userRepo = new \App\Repositories\UserRepository();
            $userService = new \App\Services\UserService($userRepo);
            $controller = new $class($userService);
        } elseif ($class === 'App\Controllers\ApiController') {
            // NOTE: If you updated ApiController to use the Interface, use these lines:
            // $repo = new \App\Repositories\LikeRepository();
            // $controller = new $class($repo);

            // If ApiController is NOT refactored yet, use this:
            $controller = new $class();
        } else {
            // For all other controllers (Home, User, Browse) that don't need arguments
            $controller = new $class();
        }

        // --------------------------------------------------------

        $vars = $routeInfo[2];
        $controller->$method($vars);
        break;
}

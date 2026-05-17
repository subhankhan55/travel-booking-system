protected $routeMiddleware = [
    // ... other middleware
    'admin' => \App\Http\Middleware\CheckAdmin::class,
];
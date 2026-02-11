<?php
'web' => [
        // ...
        \App\Http\Middleware\SetLocaleFromUser::class,
    ],
'api' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
	\App\Http\Middleware\SetLocaleFromUser::class,
],
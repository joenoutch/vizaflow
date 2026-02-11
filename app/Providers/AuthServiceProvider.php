<?php
protected $policies = [
    \App\Models\Agency::class => \App\Policies\AgencyPolicy::class,
    \App\Models\ActivityLog::class => \App\Policies\ActivityLogPolicy::class,
];
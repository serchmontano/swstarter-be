<?php

use App\Jobs\ComputeStatistics;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Schedule tasks
Schedule::job(new ComputeStatistics())->everyFiveMinutes();

// Custom console commands can be registered here

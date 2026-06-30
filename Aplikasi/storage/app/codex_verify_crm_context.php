<?php
require 'Aplikasi/vendor/autoload.php';
$app = require 'Aplikasi/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$client = App\Models\Client::has('projects')->first();
$projects = App\Models\Project::where('client_id', $client?->id)->orderBy('name')->get();
$project = $projects->first();
$modules = App\Models\Module::where('project_id', $project?->id)->orderBy('name')->get();
var_export([
  'client' => $client?->name,
  'project_count' => $projects->count(),
  'first_project' => $project?->name,
  'module_count_for_first_project' => $modules->count(),
]);

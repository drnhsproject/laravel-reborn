<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomController extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:custom-controller {name} {--path=app/Http/Controllers}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new custom controller in a specified location';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $path = $this->option('path');

        // Ensure the path ends with a slash
        if (!Str::endsWith($path, '/')) {
            $path .= '/';
        }

        // Full path to the new controller
        $fullPath = base_path($path . $name . '.php');

        // Check if the directory exists, if not, create it
        if (!File::isDirectory(dirname($fullPath))) {
            File::makeDirectory(dirname($fullPath), 0755, true);
        }

        // Generate namespace from path
        $namespace = $this->generateNamespace($path);

        // Create the controller file
        File::put($fullPath, $this->getStubContent($name, $namespace));

        $this->info("Controller created successfully at {$path}");
    }

    protected function getStubContent($name, $namespace)
    {
        $stub = File::get(base_path('stubs/controller.stub'));

        return str_replace(
            ['{{ namespace }}', '{{ class }}'],
            [$namespace, $name],
            $stub
        );
    }

    protected function generateNamespace($path)
    {
        $namespacePath = str_replace('/', '\\', Str::replaceFirst('app/', '', $path));

        return 'App\\' . rtrim($namespacePath, '\\');
    }
}

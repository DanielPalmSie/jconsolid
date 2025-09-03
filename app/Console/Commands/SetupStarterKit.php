<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;

class SetupStarterKit extends Command
{
    protected $signature = 'starter-kit:setup {name? : The name of the project}';
    protected $description = 'Replace project placeholders in starter kit files';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Get project name from argument or directory name
        $projectName = $this->argument('name') ?: basename(base_path());
        $this->info("Setting up project: {$projectName}");
        $placeholder = '__PROJECT_NAME__';

        $count = 0;

        // 1. Process .kubernetes directory
        if (File::isDirectory(base_path('.kubernetes'))) {
            $kubernetesFiles = Finder::create()
                ->files()
                ->in(base_path('.kubernetes'))
                ->name('*.yaml');

            foreach ($kubernetesFiles as $file) {
                $content = $file->getContents();
                $updated = str_replace($placeholder, $projectName, $content);

                if ($content !== $updated) {
                    File::put($file->getRealPath(), $updated);
                    $this->info("Updated: " . $file->getRelativePathname());
                    $count++;
                }
            }
        } else {
            $this->warn(".kubernetes directory not found");
        }

        // 2. Process .env.example file
        $envExamplePath = base_path('.env.example');
        if (File::exists($envExamplePath)) {
            $content = File::get($envExamplePath);
            $updated = str_replace($placeholder, $projectName, $content);

            if ($content !== $updated) {
                File::put($envExamplePath, $updated);
                $this->info("Updated: .env.example");
                $count++;
            }
        } else {
            $this->warn(".env.example file not found");
        }

        // 3. Also update the actual .env file if it exists
        $envPath = base_path('.env');
        if (File::exists($envPath)) {
            $content = File::get($envPath);
            $updated = str_replace($placeholder, $projectName, $content);

            if ($content !== $updated) {
                File::put($envPath, $updated);
                $this->info("Updated: .env");
                $count++;
            }
        }

        if ($count > 0) {
            $this->info("Replaced {$placeholder} with '{$projectName}' in {$count} files.");
        } else {
            $this->info("No files with {$placeholder} placeholder found.");
        }

        $this->info('Starter kit setup completed!');
        return Command::SUCCESS;
    }
}

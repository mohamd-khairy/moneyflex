<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Copies the Swagger UI assets out of the composer package into public/, where
 * the /swagger page loads them from. Run after installing dependencies, or
 * after updating swagger-api/swagger-ui.
 */
class PublishSwaggerUi extends Command
{
    protected $signature = 'swagger:publish {--force : Overwrite existing files}';

    protected $description = 'Copy the Swagger UI assets into public/vendor/swagger-ui';

    /**
     * Only the files the page actually loads; the package ships a lot more.
     *
     * @var array<int, string>
     */
    private const ASSETS = [
        'swagger-ui.css',
        'swagger-ui-bundle.js',
        'swagger-ui-standalone-preset.js',
        'favicon-16x16.png',
        'favicon-32x32.png',
    ];

    public function handle(): int
    {
        $source = base_path('vendor/swagger-api/swagger-ui/dist');
        $target = public_path('vendor/swagger-ui');

        if (! File::isDirectory($source)) {
            $this->components->error('swagger-api/swagger-ui is not installed. Run: composer require --dev swagger-api/swagger-ui');

            return self::FAILURE;
        }

        File::ensureDirectoryExists($target);

        foreach (self::ASSETS as $asset) {
            $destination = $target.DIRECTORY_SEPARATOR.$asset;

            if (File::exists($destination) && ! $this->option('force')) {
                $this->components->twoColumnDetail($asset, '<fg=yellow>SKIPPED</>');

                continue;
            }

            File::copy($source.DIRECTORY_SEPARATOR.$asset, $destination);
            $this->components->twoColumnDetail($asset, '<fg=green>COPIED</>');
        }

        $this->components->info('Swagger UI published. Open '.url('/swagger'));

        return self::SUCCESS;
    }
}

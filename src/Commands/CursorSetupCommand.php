<?php

namespace Hisoft\Conventions\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Command to install Cursor rules.
 *
 * Copies convention rules and optional RPI workflow (overview rule + skills) from
 * the package to `.cursor/rules/` and `.cursor/skills/`.
 *
 * @package Hisoft\Conventions\Commands
 */
class CursorSetupCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'hisoft:cursor 
                            {--api : Install rules for API projects (PHP only)}
                            {--inertia : Install rules for Inertia projects (PHP + Vue/React)}
                            {--rpi : Install RPI overview rule and Cursor skills (workflow)}
                            {--force : Overwrite existing files without confirmation}';

    /**
     * @var string
     */
    protected $description = 'Install Cursor rules for Hisoft conventions and optional RPI workflow skills';

    /**
     * Execute the command.
     */
    public function handle(): int
    {
        $installConvention = $this->option('api') || $this->option('inertia');
        $installRpi = (bool) $this->option('rpi');
        $conventionType = null;

        if (! $installConvention && ! $installRpi) {
            if (! $this->input->isInteractive()) {
                $this->error('In non-interactive mode, specify --api, --inertia, and/or --rpi.');

                return self::FAILURE;
            }

            $conventionType = $this->choice(
                'What type of project is this?',
                ['api' => 'API (PHP only)', 'inertia' => 'Inertia (PHP + Vue/React)'],
                'api'
            );
            $installConvention = true;

            $installRpi = $this->confirm('Install RPI workflow (overview rule + Cursor skills under .cursor/skills/)?', true);
        } else {
            $conventionType = $this->resolveConventionTypeFromFlags();
            if ($conventionType === false) {
                return self::FAILURE;
            }
        }

        if ($installConvention && $conventionType === null) {
            $this->error('Convention install requested but no project type. Use --api or --inertia.');

            return self::FAILURE;
        }

        if (! $installConvention && ! $installRpi) {
            $this->error('Nothing to install. Use --api, --inertia, and/or --rpi.');

            return self::FAILURE;
        }

        if ($installConvention) {
            if ($this->installConventionRules((string) $conventionType) === self::FAILURE) {
                return self::FAILURE;
            }
        }

        if ($installRpi) {
            if ($this->installRpiAssets() === self::FAILURE) {
                return self::FAILURE;
            }
        }

        return self::SUCCESS;
    }

    /**
     * @return string|null|false null when neither flag set, false on conflict
     */
    private function resolveConventionTypeFromFlags(): string|null|false
    {
        if ($this->option('api') && $this->option('inertia')) {
            $this->error('Cannot use both --api and --inertia options.');

            return false;
        }

        if ($this->option('api')) {
            return 'api';
        }

        if ($this->option('inertia')) {
            return 'inertia';
        }

        return null;
    }

    private function packageCursorPath(): string
    {
        return dirname(__DIR__, 2) . '/resources/cursor';
    }

    private function installConventionRules(string $type): int
    {
        $source = $this->packageCursorPath() . "/hisoft-{$type}.mdc";
        $target = base_path('.cursor/rules/hisoft.mdc');

        if (! File::exists($source)) {
            $this->error('Rules file not found in package.');

            return self::FAILURE;
        }

        if (File::exists($target) && ! $this->option('force')) {
            if (! $this->confirm('File .cursor/rules/hisoft.mdc already exists. Overwrite?', true)) {
                $this->info('Convention rules skipped.');

                return self::SUCCESS;
            }
        }

        File::ensureDirectoryExists(dirname($target));
        File::copy($source, $target);

        $this->info("✓ Cursor convention rules ({$type}) installed at .cursor/rules/hisoft.mdc");

        return self::SUCCESS;
    }

    private function installRpiAssets(): int
    {
        $packageRoot = $this->packageCursorPath();
        $rpiRuleSource = $packageRoot . '/rpi.mdc';
        $skillsSource = $packageRoot . '/skills';

        if (! File::exists($rpiRuleSource)) {
            $this->error('RPI overview rule (rpi.mdc) not found in package.');

            return self::FAILURE;
        }

        if (! File::isDirectory($skillsSource)) {
            $this->error('RPI skills directory not found in package.');

            return self::FAILURE;
        }

        if ($this->rpiWouldOverwriteTargets($rpiRuleSource, $skillsSource) && ! $this->option('force')) {
            if (! $this->confirm('RPI Cursor rule or skills already exist. Overwrite?', true)) {
                $this->info('RPI workflow skipped.');

                return self::SUCCESS;
            }
        }

        $rulesDir = base_path('.cursor/rules');
        File::ensureDirectoryExists($rulesDir);
        File::copy($rpiRuleSource, $rulesDir . DIRECTORY_SEPARATOR . 'rpi.mdc');

        $skillsTarget = base_path('.cursor/skills');
        File::ensureDirectoryExists($skillsTarget);

        $skillsBase = realpath($skillsSource);
        if ($skillsBase === false) {
            $this->error('Could not resolve RPI skills source path.');

            return self::FAILURE;
        }

        foreach (File::allFiles($skillsSource) as $file) {
            $from = $file->getRealPath();
            if ($from === false) {
                continue;
            }

            $relative = $this->relativePathUnderBase($skillsBase, $from);
            $dest = $skillsTarget . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            File::ensureDirectoryExists(dirname($dest));
            File::copy($from, $dest);
        }

        $this->info('✓ RPI overview installed at .cursor/rules/rpi.mdc');
        $this->info('✓ RPI skills installed under .cursor/skills/ (brainstorm, research, plan, iterate, implement, investigate)');

        return self::SUCCESS;
    }

    private function relativePathUnderBase(string $baseRealpath, string $fileRealpath): string
    {
        $base = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $baseRealpath), DIRECTORY_SEPARATOR);
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $fileRealpath);
        $prefix = $base . DIRECTORY_SEPARATOR;

        if (! str_starts_with($path, $prefix)) {
            return basename($path);
        }

        return substr($path, strlen($prefix));
    }

    private function rpiWouldOverwriteTargets(string $rpiRuleSource, string $skillsSource): bool
    {
        $rpiTarget = base_path('.cursor/rules/rpi.mdc');
        if (File::exists($rpiTarget)) {
            return true;
        }

        $skillsBase = realpath($skillsSource);
        if ($skillsBase === false) {
            return false;
        }

        foreach (File::allFiles($skillsSource) as $file) {
            $from = $file->getRealPath();
            if ($from === false) {
                continue;
            }

            $relative = $this->relativePathUnderBase($skillsBase, $from);
            $dest = base_path('.cursor/skills/' . str_replace('/', DIRECTORY_SEPARATOR, $relative));
            if (File::exists($dest)) {
                return true;
            }
        }

        return false;
    }
}

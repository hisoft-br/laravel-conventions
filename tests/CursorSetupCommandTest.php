<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    File::deleteDirectory(base_path('.cursor'));
    File::delete(base_path('AGENTS.md'));
});

it('publishes agents file for api projects', function (): void {
    Artisan::call('vendor:publish', ['--tag' => 'hisoft-api']);

    expect(base_path('AGENTS.md'))->toBeFile();

    $content = File::get(base_path('AGENTS.md'));
    expect($content)->toContain('Hisoft Conventions - Agent Rules');
    expect($content)->toContain('Priority');
});

it('publishes agents file for inertia projects', function (): void {
    Artisan::call('vendor:publish', ['--tag' => 'hisoft-inertia']);

    expect(base_path('AGENTS.md'))->toBeFile();

    $content = File::get(base_path('AGENTS.md'));
    expect($content)->toContain('Hisoft Conventions - Agent Rules');
    expect($content)->toContain('Priority');
});

it('installs cursor rules file for api projects', function (): void {
    Artisan::call('hisoft:cursor', ['--api' => true]);

    expect(base_path('.cursor/rules/hisoft.mdc'))->toBeFile();

    $content = File::get(base_path('.cursor/rules/hisoft.mdc'));
    expect($content)->toContain('Hisoft Conventions');
    expect($content)->toContain('globs: **/*.php');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/crud.md');
    expect($content)->toContain('.ai/upstream/resources.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('installs cursor rules file for inertia projects', function (): void {
    Artisan::call('hisoft:cursor', ['--inertia' => true]);

    expect(base_path('.cursor/rules/hisoft.mdc'))->toBeFile();

    $content = File::get(base_path('.cursor/rules/hisoft.mdc'));
    expect($content)->toContain('Hisoft Conventions');
    expect($content)->toContain('globs: **/*.{php,vue,ts,tsx,js,jsx}');
    expect($content)->toContain('.ai/upstream/conventions.md');
    expect($content)->toContain('.ai/upstream/pages.md');
    expect($content)->toContain('.ai/upstream/forms.md');
    expect($content)->toContain('.ai/upstream/props.md');
    expect($content)->toContain('.ai/upstream/components.md');
    expect($content)->toContain('.ai/local/overrides.md');
});

it('prompts for project type when no option is provided', function (): void {
    $this->artisan('hisoft:cursor')
        ->expectsChoice('What type of project is this?', 'api', ['api' => 'API (PHP only)', 'inertia' => 'Inertia (PHP + Vue/React)'])
        ->expectsConfirmation('Install RPI workflow (overview rule + Cursor skills under .cursor/skills/)?', 'no')
        ->assertSuccessful();

    expect(base_path('.cursor/rules/hisoft.mdc'))->toBeFile();

    $content = File::get(base_path('.cursor/rules/hisoft.mdc'));
    expect($content)->toContain('globs: **/*.php');
});

it('fails when both api and inertia options are provided', function (): void {
    $this->artisan('hisoft:cursor', ['--api' => true, '--inertia' => true])
        ->assertFailed();
});

it('does not overwrite existing file without force flag', function (): void {
    // First install
    Artisan::call('hisoft:cursor', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.cursor/rules/hisoft.mdc');
    $customContent = "# Custom Rules\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again without --force, simulating "no" response to confirmation
    $this->artisan('hisoft:cursor', ['--api' => true])
        ->expectsConfirmation('File .cursor/rules/hisoft.mdc already exists. Overwrite?', 'no')
        ->assertSuccessful();

    // File should remain unchanged
    expect(File::get($targetPath))->toBe($customContent);
});

it('overwrites existing file with force flag', function (): void {
    // First install
    Artisan::call('hisoft:cursor', ['--api' => true]);

    // Modify the file
    $targetPath = base_path('.cursor/rules/hisoft.mdc');
    $customContent = "# Custom Rules\n\nThis was modified.";
    File::put($targetPath, $customContent);

    // Run again with --force
    Artisan::call('hisoft:cursor', ['--api' => true, '--force' => true]);

    // File should be overwritten with original content
    $content = File::get($targetPath);
    expect($content)->toContain('Hisoft Conventions');
    expect($content)->not->toBe($customContent);
});

it('creates cursor rules directory if not exists', function (): void {
    expect(base_path('.cursor/rules'))->not->toBeDirectory();

    Artisan::call('hisoft:cursor', ['--api' => true]);

    expect(base_path('.cursor/rules'))->toBeDirectory();
    expect(base_path('.cursor/rules/hisoft.mdc'))->toBeFile();
});

it('installs rpi overview and skills with rpi flag only', function (): void {
    Artisan::call('hisoft:cursor', ['--rpi' => true]);

    expect(base_path('.cursor/rules/hisoft.mdc'))->not->toBeFile();

    expect(base_path('.cursor/rules/rpi.mdc'))->toBeFile();

    expect(base_path('.cursor/skills/brainstorm/SKILL.md'))->toBeFile();
    expect(base_path('.cursor/skills/research/SKILL.md'))->toBeFile();
    expect(base_path('.cursor/skills/plan/SKILL.md'))->toBeFile();
    expect(base_path('.cursor/skills/iterate/SKILL.md'))->toBeFile();
    expect(base_path('.cursor/skills/implement/SKILL.md'))->toBeFile();
    expect(base_path('.cursor/skills/investigate/SKILL.md'))->toBeFile();

    expect(base_path('.cursor/skills/brainstorm/templates/brainstorm-document.md'))->toBeFile();
    expect(base_path('.cursor/skills/plan/templates/plan-document.md'))->toBeFile();
    expect(base_path('.cursor/skills/research/templates/research-document.md'))->toBeFile();

    $brainstormSkill = File::get(base_path('.cursor/skills/brainstorm/SKILL.md'));
    expect($brainstormSkill)->toContain('name: brainstorm');

    $rpiContent = File::get(base_path('.cursor/rules/rpi.mdc'));
    expect($rpiContent)->toContain('docs/rpi/');
    expect($rpiContent)->toContain('/brainstorm');
});

it('installs convention and rpi with api and rpi flags', function (): void {
    Artisan::call('hisoft:cursor', ['--api' => true, '--rpi' => true]);

    expect(base_path('.cursor/rules/hisoft.mdc'))->toBeFile();
    expect(base_path('.cursor/rules/rpi.mdc'))->toBeFile();
    expect(base_path('.cursor/skills/plan/templates/plan-document.md'))->toBeFile();
});

it('fails in non interactive mode without options', function (): void {
    $this->artisan('hisoft:cursor', ['--no-interaction' => true])
        ->assertFailed();
});

it('does not overwrite rpi files without force flag', function (): void {
    Artisan::call('hisoft:cursor', ['--rpi' => true]);

    $targetPath = base_path('.cursor/rules/rpi.mdc');
    $customContent = "---\ndescription: custom\n---\n";
    File::put($targetPath, $customContent);

    $this->artisan('hisoft:cursor', ['--rpi' => true])
        ->expectsConfirmation('RPI Cursor rule or skills already exist. Overwrite?', 'no')
        ->assertSuccessful();

    expect(File::get($targetPath))->toBe($customContent);
});

it('overwrites rpi files with force flag', function (): void {
    Artisan::call('hisoft:cursor', ['--rpi' => true]);

    $targetPath = base_path('.cursor/rules/rpi.mdc');
    File::put($targetPath, "---\ndescription: custom\n---\n");

    Artisan::call('hisoft:cursor', ['--rpi' => true, '--force' => true]);

    $content = File::get($targetPath);
    expect($content)->toContain('Hisoft RPI');
    expect($content)->not->toContain('description: custom');
});

it('creates skills directory when installing rpi', function (): void {
    expect(base_path('.cursor/skills'))->not->toBeDirectory();

    Artisan::call('hisoft:cursor', ['--rpi' => true]);

    expect(base_path('.cursor/skills'))->toBeDirectory();
    expect(base_path('.cursor/skills/brainstorm'))->toBeDirectory();
});

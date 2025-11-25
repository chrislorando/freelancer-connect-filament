<?php

declare(strict_types=1);

namespace App;

use Laravel\Boost\Contracts\Agent;
use Laravel\Boost\Contracts\McpClient;
use Laravel\Boost\Install\Enums\McpInstallationStrategy;
use Laravel\Boost\Install\Enums\Platform;
use Laravel\Boost\Install\CodeEnvironment\CodeEnvironment;

class Antigravity extends CodeEnvironment implements McpClient
{
    public function name(): string
    {
        return 'antigravity';
    }

    public function displayName(): string
    {
        return 'Antigravity';
    }

    public function systemDetectionConfig(Platform $platform): array
    {
        return match ($platform) {
            Platform::Darwin => [
                'paths' => ['/Applications/Antigravity.app'],
            ],
            Platform::Linux => [
                'paths' => [
                    '/opt/antigravity',
                    '/usr/local/bin/antigravity',
                    '~/.local/bin/antigravity',
                ],
            ],
            Platform::Windows => [
                'paths' => [
                    '%LOCALAPPDATA%\\Programs\\Antigravity',
                ],
            ],
        };
    }

    public function projectDetectionConfig(): array
    {
        return [
            'paths' => ['.antigravity'],
        ];
    }

    public function mcpConfigPath(): string
    {
        return 'C:\Users\Chris\.gemini\antigravity\mcp_config.json';
    }

    public function mcpConfigKey(): string
    {
        return 'mcpServers';
    }
}
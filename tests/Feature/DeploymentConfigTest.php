<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class DeploymentConfigTest extends TestCase
{
    public function test_docker_configuration_is_production_oriented(): void
    {
        $dockerfile = File::get(base_path('Dockerfile'));
        $compose = File::get(base_path('docker-compose.yml'));
        $ignore = File::get(base_path('.dockerignore'));
        $phpIni = File::get(base_path('docker/php/custom.ini'));
        $dockerEnv = File::get(base_path('.env.docker.example'));

        $this->assertStringContainsString('AS web', $dockerfile);
        $this->assertStringContainsString('AS app', $dockerfile);
        $this->assertStringContainsString('libwebp-dev', $dockerfile);
        $this->assertStringContainsString('docker-php-ext-install pdo_mysql zip intl mbstring opcache gd', $dockerfile);
        $this->assertStringContainsString('docker-php-ext-configure gd', $dockerfile);
        $this->assertStringContainsString('mariadb-client', $dockerfile);

        $this->assertStringContainsString('target: web', $compose);
        $this->assertStringContainsString('target: app', $compose);
        $this->assertStringContainsString('healthcheck:', $compose);
        $this->assertStringContainsString('WEB_BIND', $compose);
        $this->assertStringContainsString('image: mysql:8.0', $compose);
        $this->assertStringContainsString('dbdata:/var/lib/mysql', $compose);

        $this->assertStringContainsString('bootstrap/cache/*.php', $ignore);
        $this->assertStringContainsString('storage/app/public/*', $ignore);
        $this->assertStringContainsString('REDIS_CLIENT=predis', $dockerEnv);
        $this->assertStringContainsString('TRUSTED_PROXIES=*', $dockerEnv);
        $this->assertStringContainsString('DB_CONNECTION=mysql', $dockerEnv);
        $this->assertStringContainsString('DB_PORT=3306', $dockerEnv);

        $this->assertStringContainsString('upload_max_filesize = 25M', $phpIni);
        $this->assertStringContainsString('post_max_size = 30M', $phpIni);

        $this->assertFileExists(base_path('docker/nginx/reverse-proxy.example.conf'));
    }
}

<?php

namespace Tests\Unit\Services;

use App\Models\Tenant;
use App\Models\TenantDatabaseConnection;
use App\Services\Tenancy\TenantDatabaseManager;
use App\Services\Tenancy\TenantResolutionException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TenantDatabaseManagerTest extends TestCase
{
    use RefreshDatabase;

    protected TenantDatabaseManager $manager;
    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->manager = app(TenantDatabaseManager::class);
        $this->tenant = Tenant::factory()->create();
    }

    /**
     * Test get connection config for a tenant
     */
    public function test_get_connection_config_returns_valid_config(): void
    {
        TenantDatabaseConnection::create([
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'tenant_test',
            'username' => 'root',
            'password' => 'password',
        ]);

        $config = $this->manager->getConnectionConfig($this->tenant);

        $this->assertEquals('mysql', $config['driver']);
        $this->assertEquals('tenant_test', $config['database']);
        $this->assertEquals('root', $config['username']);
    }

    /**
     * Test get connection config throws exception when no connection found
     */
    public function test_get_connection_config_throws_exception_when_not_found(): void
    {
        $this->expectException(TenantResolutionException::class);
        $this->manager->getConnectionConfig($this->tenant);
    }

    /**
     * Test test connection method
     */
    public function test_test_connection_returns_true_for_valid_connection(): void
    {
        $result = $this->manager->testConnection('mysql');
        $this->assertTrue($result);
    }

    /**
     * Test test connection method with invalid connection
     */
    public function test_test_connection_returns_false_for_invalid_connection(): void
    {
        $result = $this->manager->testConnection('invalid_connection_that_does_not_exist');
        $this->assertFalse($result);
    }

    /**
     * Test database name generation
     */
    public function test_database_name_matches_tenant_database_name(): void
    {
        $expectedName = $this->tenant->databaseName();

        $this->assertEquals('tenant_' . $this->tenant->id, $expectedName);
    }

    /**
     * Test record health check
     */
    public function test_record_health_check(): void
    {
        $dbConnection = TenantDatabaseConnection::create([
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'tenant_test',
            'username' => 'root',
            'password' => 'password',
        ]);

        $this->assertNull($dbConnection->fresh()->last_health_check_at);

        $this->manager->recordHealthCheck($this->tenant, true);

        $this->assertNotNull($dbConnection->fresh()->last_health_check_at);
    }

    /**
     * Test get all tenant databases
     */
    public function test_get_all_tenant_databases_returns_array(): void
    {
        $databases = $this->manager->getAllTenantDatabases();

        $this->assertIsArray($databases);
        // Should return database schema info
        foreach ($databases as $db) {
            $this->assertObjectHasProperty('database_name', $db);
            $this->assertObjectHasProperty('size_mb', $db);
        }
    }

    /**
     * Test database name format
     */
    public function test_database_name_format_is_correct(): void
    {
        $expectedFormat = 'tenant_' . $this->tenant->id;
        $actual = $this->tenant->databaseName();

        $this->assertEquals($expectedFormat, $actual);
        $this->assertStringStartsWith('tenant_', $actual);
    }

    /**
     * Test connection config structure
     */
    public function test_connection_config_has_required_fields(): void
    {
        TenantDatabaseConnection::create([
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'tenant_test',
            'username' => 'root',
            'password' => 'password',
        ]);

        $config = $this->manager->getConnectionConfig($this->tenant);

        $this->assertArrayHasKey('driver', $config);
        $this->assertArrayHasKey('host', $config);
        $this->assertArrayHasKey('port', $config);
        $this->assertArrayHasKey('database', $config);
        $this->assertArrayHasKey('username', $config);
        $this->assertArrayHasKey('password', $config);
        $this->assertArrayHasKey('charset', $config);
        $this->assertArrayHasKey('collation', $config);
    }

    /**
     * Test tenant database connection relationship
     */
    public function test_tenant_database_connection_relationship(): void
    {
        $dbConnection = TenantDatabaseConnection::create([
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => 3306,
            'database' => 'tenant_test',
            'username' => 'root',
            'password' => 'password',
        ]);

        $this->assertNotNull($this->tenant->databaseConnection);
        $this->assertEquals($dbConnection->id, $this->tenant->databaseConnection->id);
    }

    /**
     * Test database connection defaults to mysql config
     */
    public function test_connection_config_defaults_to_mysql_config(): void
    {
        $dbConnection = TenantDatabaseConnection::create([
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'database' => 'tenant_test',
            // Leave other fields null to test defaults
        ]);

        $config = $this->manager->getConnectionConfig($this->tenant);

        // Should use defaults from mysql connection config
        $this->assertNotNull($config['host']);
        $this->assertNotNull($config['port']);
        $this->assertNotNull($config['username']);
    }

    /**
     * Test update or create database connection
     */
    public function test_update_or_create_database_connection(): void
    {
        $config = [
            'tenant_id' => $this->tenant->id,
            'driver' => 'mysql',
            'database' => 'tenant_new',
            'host' => 'localhost',
            'port' => 3306,
        ];

        $created = TenantDatabaseConnection::updateOrCreate(
            ['tenant_id' => $this->tenant->id],
            $config
        );

        $this->assertNotNull($created->id);
        $this->assertEquals('tenant_new', $created->database);

        // Update with new values
        $updated = TenantDatabaseConnection::updateOrCreate(
            ['tenant_id' => $this->tenant->id],
            ['database' => 'tenant_updated']
        );

        $this->assertEquals($created->id, $updated->id);
        $this->assertEquals('tenant_updated', $updated->database);
    }
}

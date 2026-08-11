<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

/**
 * Guards the generated documentation against drifting away from the routes.
 *
 * Run `php artisan scribe:generate` after changing an endpoint.
 */
class ApiDocumentationTest extends TestCase
{
    private const SPEC = 'storage/app/private/scribe/openapi.yaml';

    /**
     * @return array<string, mixed>
     */
    private function spec(): array
    {
        $path = base_path(self::SPEC);

        $this->assertFileExists($path, 'The OpenAPI spec is missing. Run: php artisan scribe:generate');

        return Yaml::parseFile($path);
    }

    /**
     * Reduce a path to a shape that can be compared with a route URI.
     *
     * Scribe renames binding parameters ({customer} becomes {id}), so the names
     * are stripped and only the position of each parameter is kept.
     */
    private function normalise(string $path): string
    {
        return preg_replace('/\{[^}]+\}/', '{}', trim($path, '/'));
    }

    /**
     * Operations in the spec, as "GET api/v1/customers/{}".
     *
     * @return array<int, string>
     */
    private function documentedOperations(): array
    {
        $operations = [];

        foreach ($this->spec()['paths'] as $path => $item) {
            foreach (array_keys($item) as $method) {
                if (! in_array($method, ['get', 'post', 'put', 'patch', 'delete'], true)) {
                    continue;
                }

                $operations[] = mb_strtoupper($method).' '.$this->normalise($path);
            }
        }

        return array_unique($operations);
    }

    /**
     * Registered API routes in the same shape.
     *
     * PATCH is folded into PUT: they share a route and Scribe documents the
     * pair once.
     *
     * @return array<int, string>
     */
    private function registeredOperations(): array
    {
        $operations = [];

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/v1/')) {
                continue;
            }

            foreach (array_diff($route->methods(), ['HEAD', 'OPTIONS', 'PATCH']) as $method) {
                $operations[] = $method.' '.$this->normalise($route->uri());
            }
        }

        return array_unique($operations);
    }

    public function test_every_api_route_is_documented(): void
    {
        $missing = array_diff($this->registeredOperations(), $this->documentedOperations());

        $this->assertEmpty(
            $missing,
            'Undocumented routes: '.implode(', ', $missing).'. Run: php artisan scribe:generate',
        );
    }

    public function test_the_documentation_does_not_describe_routes_that_do_not_exist(): void
    {
        $extra = array_diff($this->documentedOperations(), $this->registeredOperations());

        $this->assertEmpty(
            $extra,
            'Documented but not routed: '.implode(', ', $extra).'. Run: php artisan scribe:generate',
        );
    }

    public function test_the_specification_describes_basic_auth(): void
    {
        $spec = $this->spec();

        $scheme = reset($spec['components']['securitySchemes']);

        $this->assertSame('http', $scheme['type']);
        $this->assertSame('basic', $scheme['scheme']);
        $this->assertNotEmpty($spec['security'], 'Endpoints are not marked as secured.');
    }

    public function test_write_endpoints_document_their_body_and_list_endpoints_their_filters(): void
    {
        $paths = $this->spec()['paths'];

        $create = $paths['/api/v1/customers']['post'];
        $this->assertArrayHasKey(
            'name',
            $create['requestBody']['content']['application/json']['schema']['properties'],
            'The create-customer body is not documented.',
        );

        // Filters are query parameters, not a body, on a GET.
        $list = $paths['/api/v1/customers']['get'];
        $this->assertArrayNotHasKey('requestBody', $list, 'A GET endpoint should not document a request body.');
        $this->assertContains(
            'search',
            array_column($list['parameters'], 'name'),
            'The list filters are not documented as query parameters.',
        );
    }

    public function test_the_docs_page_is_reachable_without_credentials(): void
    {
        // The docs describe the API but are not part of it, so the Basic Auth
        // middleware on the "api" group does not apply to them.
        $this->get('/docs')->assertOk();
    }

    public function test_swagger_ui_is_served_and_points_at_the_spec(): void
    {
        $this->get('/swagger')
            ->assertOk()
            ->assertSee('swagger-ui', escape: false)
            ->assertSee('/docs.openapi', escape: false);
    }

    public function test_the_swagger_ui_assets_are_published(): void
    {
        foreach (['swagger-ui.css', 'swagger-ui-bundle.js', 'swagger-ui-standalone-preset.js'] as $asset) {
            $this->assertFileExists(
                public_path("vendor/swagger-ui/{$asset}"),
                "Missing {$asset}. Run: php artisan swagger:publish",
            );
        }
    }

    public function test_the_spec_url_swagger_ui_loads_is_routable(): void
    {
        $this->get('/docs.openapi')->assertOk();
    }
}

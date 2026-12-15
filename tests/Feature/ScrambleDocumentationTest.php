<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

beforeEach(function () {
    $this->withoutMiddleware(RestrictedDocsAccess::class);
});

test('exposes the OpenAPI document for the public API', function () {
    $response = $this->getJson('/docs/api.json');

    $response->assertOk()
        ->assertJsonPath('info.title', 'TVMaze API')
        ->assertJsonPath('info.version', '1.0.0')
        ->assertJsonStructure([
            'openapi',
            'info' => ['title', 'version', 'description'],
            'paths' => [
                '/series' => ['get'],
                '/series/{id}' => ['get'],
            ],
        ]);
});

test('documents the endpoint parameters and response schema', function () {
    $document = $this->getJson('/docs/api.json')->json();

    expect($document['paths']['/series']['get']['parameters'])
        ->toContain([
            'name' => 'search',
            'in' => 'query',
            'required' => true,
            'schema' => [
                'type' => 'string',
                'minLength' => 2,
                'maxLength' => 100,
            ],
        ]);

    $pathParameter = collect($document['paths']['/series/{id}']['get']['parameters'])
        ->firstWhere('in', 'path');

    expect($pathParameter['name'])->toBe('id')
        ->and($pathParameter['required'])->toBeTrue()
        ->and($pathParameter['schema']['type'])->toBe('integer');

    expect($document['components']['schemas']['SeriesResource']['properties'])
        ->toHaveKeys(['id', 'name', 'genres', 'rating', 'schedule', 'externals']);

    expect(array_keys($document['paths']['/series']['get']['responses']))
        ->toEqualCanonicalizing(['200', '422', '502', '503']);

    expect(array_keys($document['paths']['/series/{id}']['get']['responses']))
        ->toEqualCanonicalizing(['200', '404', '422', '502', '503']);
});

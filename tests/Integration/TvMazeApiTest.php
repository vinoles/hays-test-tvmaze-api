<?php

test('searches the real TVMaze API', function () {
    if (getenv('TVMAZE_RUN_INTEGRATION_TESTS') !== 'true') {
        $this->markTestSkipped('Set TVMAZE_RUN_INTEGRATION_TESTS=true to run external API tests.');
    }

    $this->getJson('/api/series?search=girls')
        ->assertOk()
        ->assertJsonStructure(['data']);
});

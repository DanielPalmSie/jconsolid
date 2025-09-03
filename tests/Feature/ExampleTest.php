<?php

test('the application returns a successful response', function () {
    $response = $this->get('/__ok');

    $response->assertStatus(200);
});

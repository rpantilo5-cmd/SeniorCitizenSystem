<?php

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

function dummyJsonProducts(int $count = 10): array
{
    return [
        'products' => collect(range(1, $count))
            ->map(fn (int $id) => [
                'id' => $id,
                'title' => "Product {$id}",
                'price' => $id * 2.5,
            ])
            ->all(),
    ];
}

test('external products returns ten mapped products from DummyJSON', function () {
    Http::fake([
        'https://dummyjson.com/products*' => Http::response(dummyJsonProducts(), 200),
    ]);

    $this->getJson('/api/external-products')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('data.0', [
            'id' => 1,
            'name' => 'Product 1',
            'price' => 2.5,
        ]);

    Http::assertSent(fn ($request) => $request->url() === 'https://dummyjson.com/products?limit=10');
});

test('external products retries a temporary provider failure', function () {
    Http::fake([
        'https://dummyjson.com/products*' => Http::sequence()
            ->push(['message' => 'Temporary failure'], 503)
            ->push(dummyJsonProducts(), 200),
    ]);

    $this->getJson('/api/external-products')
        ->assertOk()
        ->assertJsonCount(10, 'data');

    Http::assertSentCount(2);
});

test('external products reports an unsuccessful provider response', function () {
    Http::fake([
        'https://dummyjson.com/products*' => Http::response(['message' => 'Unavailable'], 503),
    ]);

    $this->getJson('/api/external-products')
        ->assertStatus(502)
        ->assertJsonPath('message', 'The product provider returned an unsuccessful response.');
});

test('external products reports provider connection failures', function () {
    Http::fake(fn () => throw new ConnectionException('Connection failed.'));

    $this->getJson('/api/external-products')
        ->assertStatus(503)
        ->assertJsonPath('message', 'The product provider could not be reached. Please try again later.');
});

test('external products rejects incomplete provider data', function () {
    Http::fake([
        'https://dummyjson.com/products*' => Http::response(dummyJsonProducts(9), 200),
    ]);

    $this->getJson('/api/external-products')
        ->assertStatus(502)
        ->assertJsonPath('message', 'The product provider returned invalid or incomplete product data.');
});

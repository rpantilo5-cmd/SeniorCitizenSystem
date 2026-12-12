<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class ExternalProductController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $response = Http::baseUrl(config('services.dummyjson.base_url'))
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout(10)
                ->retry(3, 200)
                ->get('/products', ['limit' => 10])
                ->throw();
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'The product provider could not be reached. Please try again later.',
            ], 503);
        } catch (RequestException $exception) {
            report($exception);

            return response()->json([
                'message' => 'The product provider returned an unsuccessful response.',
            ], 502);
        }

        $products = $response->json('products');

        if (! \is_array($products) || \count($products) < 10) {
            return response()->json([
                'message' => 'The product provider returned invalid or incomplete product data.',
            ], 502);
        }

        $mappedProducts = [];

        foreach (\array_slice($products, 0, 10) as $product) {
            if (
                ! \is_array($product)
                || ! isset($product['id'], $product['title'], $product['price'])
                || ! \is_numeric($product['id'])
                || ! \is_string($product['title'])
                || ! \is_numeric($product['price'])
            ) {
                return response()->json([
                    'message' => 'The product provider returned invalid or incomplete product data.',
                ], 502);
            }

            $mappedProducts[] = [
                'id' => (int) $product['id'],
                'name' => $product['title'],
                'price' => (float) $product['price'],
            ];
        }

        return response()->json(['data' => $mappedProducts]);
    }
}

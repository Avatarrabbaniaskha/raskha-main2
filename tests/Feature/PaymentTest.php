<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Payment;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_creation_with_proof()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a product
        $product = Product::factory()->create();

        // Simulate session-based authentication, cart, and checkout address data
        session(['user' => $user->id]);
        session(['cart' => [
            [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image,
            ]
        ]]);
        session(['checkout_shipping' => [
            'name' => 'Test User',
            'phone' => '08123456789',
            'postal' => '12345',
            'street' => 'Jl. Test',
            'detail' => 'RT 01/RW 02',
            'payment_method' => 'bank',
        ]]);
        session(['payment_expired_at' => now()->addMinutes(10)]);

        // Create a fake uploaded file
        $file = \Illuminate\Http\UploadedFile::fake()->image('payment_proof.jpg');

        // Simulate payment submission
        $response = $this->post('/payment/submit', [
            'payment_method' => 'bank',
            'payment_proof' => $file,
        ]);

        $response->assertRedirect('/riwayat-pesanan');

        // Check if payment was created
        $this->assertDatabaseHas('payments', [
            'customer_name' => $user->name,
            'method' => 'bank',
        ]);
    }
}
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\StripeController;
use App\Models\Produit;
use Illuminate\Http\Request;
use Mockery;

class TestAvecMocks extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_ajouter_produit_au_panier(): void
    {
        // Arrange
        $produit = new Produit();
        $produit->nom = 'Magnésie';
        $produit->prix = 15;

        $controller = Mockery::mock(PanierController::class)
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        $controller->shouldReceive('trouverProduit')
            ->with(1)
            ->once()
            ->andReturn($produit);

        $request = Request::create('/panier/ajouter/1', 'POST', [
            'quantite' => 5
        ]);

        config(['session.driver' => 'array']);
        session()->put('panier', []);

        // Act
        $controller->ajouter($request, 1);

        // Assert
        $panier = session()->get('panier');

        $this->assertEquals(5, $panier[1]['quantite']);
        $this->assertEquals('Magnésie', $panier[1]['nom']);
        $this->assertEquals(15, $panier[1]['prix']);
    }

    public function test_creation_session_stripe(): void
    {
        // Arrange
        config([
            'session.driver' => 'array',
            'services.stripe.secret' => 'sk_test_fictive'
        ]);

        session()->forget('coupon');

        session()->put('panier', [
            1 => [
                'nom' => 'Magnésie',
                'prix' => 15,
                'quantite' => 3
            ]
        ]);

        $fausseSession = (object) [
            'url' => 'https://checkout.stripe.com/test'
        ];

        $controller = Mockery::mock(StripeController::class)
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        $controller->shouldReceive('creerSessionStripe')
            ->once()
            ->withArgs(function ($params) {
                return
                    $params['line_items'][0]['price_data']['unit_amount'] === 1500
                    && $params['line_items'][0]['quantity'] === 3
                    && $params['mode'] === 'payment';
            })
            ->andReturn($fausseSession);

        $request = Request::create('/stripe/payer', 'POST');

        // Act
        $response = $controller->payer($request);

        // Assert
        $this->assertEquals('https://checkout.stripe.com/test', $response->getTargetUrl());

        $this->assertEquals(302, $response->getStatusCode());
    }
}

<?php
use App\Models\Produit;
use Database\Seeders\ProduitSeeder;

test('refuse une quantité de 0 dans le panier', function () {
    $this->seed(ProduitSeeder::class);
    $produit = Produit::first();
    $reponse = $this->post('/panier/ajouter/' . $produit->id, ['quantite' => 0]);
    $reponse->assertSessionHasErrors('quantite');
});

test('refuse une quantité de 5 dans le panier', function () {
    $this->seed(ProduitSeeder::class);
    $produit = Produit::first();
    $reponse = $this->post('/panier/ajouter/' . $produit->id, ['quantite' => 5]);
    $reponse->assertSessionHasNoErrors();
});

test('refuse une quantité de 15 dans le panier', function () {
    $this->seed(ProduitSeeder::class);
    $produit = Produit::first();
    $reponse = $this->post('/panier/ajouter/' . $produit->id, ['quantite' => 15]);
    $reponse->assertSessionHasErrors('quantite');
});

test('refuse une quantité de 2.5 dans le panier', function () {
    $this->seed(ProduitSeeder::class);
    $produit = Produit::first();
    $reponse = $this->post('/panier/ajouter/' . $produit->id, ['quantite' => 2.5]);
    $reponse->assertSessionHasErrors('quantite');
});
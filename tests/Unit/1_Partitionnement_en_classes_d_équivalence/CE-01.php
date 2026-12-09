<?php

test('refuse une quantité inférieure à 1', function () {
    $quantite = 0;
    $resultat = ajouter(quantite);

    expect(resultat)->toBeFalse();
});

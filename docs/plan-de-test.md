Plan de test - Climbly

Règle de métier #1 -  Validation de la quantité

1. Le partitionnement en classes d'équivalence.
   - CE-01    Quantité inférieure à 1                  ex: 0            invalide
   - CE-02    Quantité comprise entre 1 et 10          ex: 5            valide
   - CE-03    Quantité supérieure à 10                 ex: 15           invalide
   - CE-04    Quantité non entière                     ex: 2.5          invalide
   - CE-05    Quantité qui n'est pas un nombre         ex: "abc"        invalide
 
3. L'analyse des valeurs limites.
   - BLB   : 0
   - LB    : 1
   - UB    : 10
   - AUB   : 11 

5. Les tables de décision.

    C1 - produit existant
    C2 - quantité valide

                R1        R2        R3        R4                              R1        R2        R3        
    C1          V         V         F         F        ->         C1          V         V         F         
    C2          V         F         V         F                   C2          V         F         -        

    actions:
       1. Ajouter au panier
       2. Produit introuvable
       3. Quantité invalide
 
Donc nous avons trois cas de test distincts:

Cas                Règle            Produit existant            Quantité            Résultat
Cas #1             R1               Oui                         5                   Ajout réussi
Cas #2             R2               Oui                         11                  Quantité invalide
Cas #3             R3               Non                         5                   Produit introuvable

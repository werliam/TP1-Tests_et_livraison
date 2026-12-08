# Plan de test — Climbly

## Règle métier #1 — Validation de la quantité

### 1. Partitionnement en classes d'équivalence

| Identifiant | Classe d'équivalence | Exemple | Validité |
|---|---|---|---|
| CE-01 | Quantité inférieure à 1 | `0` | Invalide |
| CE-02 | Quantité comprise entre 1 et 10 | `5` | Valide |
| CE-03 | Quantité supérieure à 10 | `15` | Invalide |
| CE-04 | Quantité non entière | `2.5` | Invalide |
| CE-05 | Quantité qui n'est pas un nombre | `"abc"` | Invalide |

### 2. Analyse des valeurs limites

| Type de limite | Valeur |
|---|---:|
| BLB | 0 |
| LB | 1 |
| UB | 10 |
| AUB | 11 |

### 3. Tables de décision

#### 3.1. Conditions

| Identifiant | Condition |
|---|---|
| C1 | Produit existant |
| C2 | Quantité valide |

#### 3.2. Actions

| Identifiant | Action |
|---|---|
| A1 | Ajouter au panier |
| A2 | Produit introuvable |
| A3 | Quantité invalide |

#### 3.3. Table de décision complète

| Conditions | R1 | R2 | R3 | R4 |
|---|:---:|:---:|:---:|:---:|
| C1 | V | V | F | F |
| C2 | V | F | V | F |

#### 3.4. Table de décision simplifiée

| Conditions | R1 | R2 | R3 |
|---|:---:|:---:|:---:|
| C1 | V | V | F |
| C2 | V | F | — |

### 4. Cas de tests

Nous avons donc trois cas de tests distincts :

| Identifiant | Règle | Produit existant | Quantité | Résultat attendu |
|---|:---:|:---:|---:|---|
| Cas #1 | R1 | Oui | 5 | Ajout réussi |
| Cas #2 | R2 | Oui | 11 | Quantité invalide |
| Cas #3 | R3 | Non | 5 | Produit introuvable |

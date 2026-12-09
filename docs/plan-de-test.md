# Plan de test — Climbly

## Règle métier #1 — Validation de la quantité

### 1. Partitionnement en classes d'équivalence

#### panier

| Identifiant | Classe d'équivalence | Exemple | Validité |
|---|---|---|---|
| CE-01 | Quantité inférieure à 1 | `0` | Invalide |
| CE-02 | Quantité comprise entre 1 et 10 | `5` | Valide |
| CE-03 | Quantité supérieure à 10 | `15` | Invalide |
| CE-04 | Quantité non entière | `2.5` | Invalide |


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

Les règles R3 et R4 produisent le même résultat, donc nous pouvons les fusionner.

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


## Règle métier #2 — Rabais fixe plafonné au sous-total

### 1. Partitionnement en classes d'équivalence

Pour cet exemple, imaginons un sous-total fictif de 100$.

| Identifiant | Classe d'équivalence | Exemple | Validité |
|---|---|---|---|
| CE-01 | Rabais compris entre 0 et le sous-total | 50$ | Valide |
| CE-02 | Rabais inférieur à 0 | -10$ | Invalide |
| CE-03 | Rabais supérieur au sous-total | 150$ | Valide mais retombé a 100$ |
| CE-04 | Rabais qui n'est pas un nombre | "abc" | Invalide |


### 2. Analyse des valeurs limites

| Type de limite | Valeur |
|---|---:|
| BLB | -0.01$ |
| LB | 0$ |
| UB | 100$ |
| AUB | 100.01$ |

### 3. Tables de décision

#### 3.1. Conditions

| Identifiant | Condition |
|---|---|
| C1 | Le rabais est-il un nombre valide ? |
| C2 | Le rabais est-il supérieur ou égal à 0 ? |
| C3 | Le rabais est-il supérieur au sous-total ? |

#### 3.2. Actions

| Identifiant | Action |
|---|---|
| A1 | Appliquer le rabais normalement |
| A2 | Rabaisser le rabais au sous-total |
| A3 | Rabais invalide |

#### 3.3. Table de décision complète

| Conditions | R1 | R2 | R3 | R4 | R5 | R6 | R7 | R8 |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| C1 | V | V | V | V | F | F | F | F |
| C2 | V | V | F | F | V | V | F | F |
| C3 | V | F | V | F | V | F | V | F |

#### 3.4. Table de décision simplifiée

Tout nombre invalide devient intrinsèquement un rabais invalide, donc nous pouvons fusionner ces situations.
De plus, le R3 est impossible puisqu'un nombre négatif ne peut pas être supérieur au sous-total.

| Conditions | R1 | R2 | R3 | R4 |
|---|:---:|:---:|:---:|:---:|
| C1 | V | V | V | F |
| C2 | V | V | F | — |
| C3 | V | F | — | — |

### 4. Cas de tests

Nous avons donc trois cas de tests distincts :

| Identifiant | Règle | Sous-total | Rabais | Résultat attendu |
|---|:---:|:---:|---:|---|
| Cas #1 | R1 | 100$ | 150$ | Total de 0$ |
| Cas #2 | R2 | 100$ | 25$ | Total de 75$ |
| Cas #3 | R3 | 100$ | -10$ | Rabais invalide |
| Cas #4 | R4 | 100$ | "abc" | Rabais invalide |



## Comment lire les tableaux

| Code | Signification | Exemple dans le panier |
|---|---|---|
| `CE` | Classe d’équivalence. Groupe de valeurs traitées de la même façon. | Les quantités entières de `1` à `10` sont acceptées. |
| `BLB` | Juste sous le minimum | `0` |
| `LB` | Minimum | `1` |
| `UB` | Maximum | `10` |
| `AUB` | Juste au-dessus du maximum | `11` |
| `C` | Condition à vérifier | `C1` demande si le produit existe. |
| `A` | Action ou résultat possible | `A2` correspond à « Produit introuvable ». |
| `R` | Règle de décision. Une combinaison de conditions. | Dans la table simplifiée, `R3` donne « Produit introuvable » peu importe la quantité. |
| `V` / `F` | Vrai / Faux | `C1 = F` signifie que le produit n’existe pas. |
| `—` | La condition ne change pas le résultat. | Dans `R3`, `C2 = —` signifie que la validité de la quantité n’a pas d’importance. |

| Syntaxe Markdown | Rôle |
|---|---|
| `\|` | Sépare les colonnes. |
| `---` | Sépare les titres des données. |
| `---:` | Aligne le contenu à droite. |
| `:---:` | Centre le contenu. |
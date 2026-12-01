# Livrable : Modèle Logique de Données (MLD)

## 1. Présentation des tables

### AUTEUR
- `id_auteur` (PK)
- `nom_auteur`

### ARTICLES
- `id_articles` (PK)
- `image_article`
- `titre_article`
- `contenu_article`
- `id_auteur` (FK)

### TAG
- `id_tag` (PK)
- `image_tag`
- `lien_tag`
- `id_auteur` (FK)

## 2. Les relations

### Relation 1 : AUTEUR – ARTICLES

**AUTEUR (0,N) crée ARTICLES (1,1)**

- Un auteur peut créer zéro ou plusieurs articles.
- Un article est créé par un seul auteur.

### Relation 2 : AUTEUR – TAG

**AUTEUR (0,N) ajoute TAG (1,1)**

- Un auteur peut ajouter zéro ou plusieurs tags.
- Un tag est ajouté par un seul auteur.

## 3. MLD final

```sql
AUTEUR (
    id_auteur PK,
    nom_auteur
)

ARTICLES (
    id_articles PK,
    image_article,
    titre_article,
    contenu_article,
    id_auteur FK
)

TAG (
    id_tag PK,
    image_tag,
    lien_tag,
    id_auteur FK
)
```

## 4. Conclusion

Le modèle contient trois tables : AUTEUR, ARTICLES et TAG.

Les deux relations sont de type **1:N (One-to-Many)**.

La clé étrangère `id_auteur` permet de relier les tables ARTICLES et TAG à la table AUTEUR.
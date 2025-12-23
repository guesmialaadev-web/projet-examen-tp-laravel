# Routes pour les Images - AlaaShop

## Routes disponibles pour les images

### 1. Images stockées localement (Storage Laravel)

**Route automatique :** `/storage/{chemin_vers_image}`

**Exemple :**
- Image stockée dans : `storage/app/public/images/produit1.jpg`
- URL accessible : `http://localhost:8000/storage/images/produit1.jpg`

**Configuration nécessaire :**
```bash
php artisan storage:link
```

Cette commande crée un lien symbolique de `public/storage` vers `storage/app/public`

### 2. Images externes (URLs)

Les produits peuvent utiliser des URLs externes (comme Pexels, Unsplash, etc.)
- Exemple : `https://images.pexels.com/photos/4202325/pexels-photo-4202325.jpeg`

### 3. Accessor dans le modèle Product

Le modèle `Product` a maintenant un accessor `image_url` qui gère automatiquement :
- Les URLs externes (commence par http:// ou https://)
- Les images locales (utilise `asset('storage/...')`)

**Utilisation dans les vues :**
```blade
<img src="{{ $product->image_url ?? $product->image }}" alt="{{ $product->name }}">
```

## Structure des dossiers

```
storage/
  app/
    public/
      images/          ← Placez vos images ici
        produit1.jpg
        produit2.jpg
        ...
```

## Comment ajouter une image locale

1. **Placer l'image dans le dossier :**
   ```
   storage/app/public/images/nom-image.jpg
   ```

2. **Mettre à jour le produit dans la base de données :**
   ```php
   $product->update(['image' => 'images/nom-image.jpg']);
   ```

3. **L'image sera accessible via :**
   ```
   http://localhost:8000/storage/images/nom-image.jpg
   ```

## Exemple de code pour uploader une image

```php
// Dans un contrôleur
if ($request->hasFile('image')) {
    $image = $request->file('image');
    $imageName = time() . '.' . $image->getClientOriginalExtension();
    $image->storeAs('public/images', $imageName);
    
    $product->update(['image' => 'images/' . $imageName]);
}
```

## Routes actives

- ✅ `/storage/*` - Servir les fichiers depuis `storage/app/public`
- ✅ Accessor `$product->image_url` - Gère automatiquement les URLs locales et externes


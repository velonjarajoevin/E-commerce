<?php
// app/models/photo.php : URL d'une photo de produit

/**
 * Retourne l'URL publique d'une photo à partir du nom de fichier stocké en base.
 * - fichier présent dans public/uploads/ (ajouté depuis le backoffice) -> /uploads/...
 * - sinon image du template -> /assets/images/...
 */
if (!function_exists('photo_url')) {
    function photo_url(?string $fichier): string
    {
        if (!$fichier) {
            return '/assets/images/single-product-01.jpg';
        }
        $fichier = basename($fichier); // pas de "../"
        if (is_file(__DIR__ . '/../../public/uploads/' . $fichier)) {
            return '/uploads/' . rawurlencode($fichier);
        }
        return '/assets/images/' . rawurlencode($fichier);
    }
}
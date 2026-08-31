<?php

namespace App\Support;

class Html
{
    /**
     * Nettoie un fragment HTML saisi via l'éditeur riche (Quill) avant stockage :
     * ne conserve qu'une liste blanche de balises de mise en forme simple, retire
     * tout attribut potentiellement dangereux (on*, style, javascript: dans href).
     */
    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $allowed = '<p><br><strong><b><em><i><u><s><ul><ol><li><a><h1><h2><h3><h4><blockquote>';
        $clean = strip_tags($html, $allowed);

        // Retire tout attribut sauf href/target/rel sur les liens (anti on*, anti javascript:)
        $clean = preg_replace_callback('/<a\s+([^>]*)>/i', function ($m) {
            if (preg_match('/href\s*=\s*"([^"]*)"/i', $m[1], $hrefMatch)) {
                $href = $hrefMatch[1];
                if (preg_match('/^\s*javascript:/i', $href)) {
                    return '<a>';
                }
                return '<a href="'.htmlspecialchars($href, ENT_QUOTES).'" target="_blank" rel="noopener noreferrer">';
            }
            return '<a>';
        }, $clean);

        // Retire tout attribut restant sur les autres balises autorisées
        $clean = preg_replace('/<(p|br|strong|b|em|i|u|s|ul|ol|li|h1|h2|h3|h4|blockquote)\s+[^>]*>/i', '<$1>', $clean);

        return trim($clean);
    }
}

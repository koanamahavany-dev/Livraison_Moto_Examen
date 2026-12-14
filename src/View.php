<?php
namespace App;

class View
{
    public static function render(string $title, string $content): void
    {
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
        echo '<title>' . $safeTitle . '</title><link rel="stylesheet" href="/style.css"></head><body>';
        echo '<header><h1>Coopérative Livraison Moto</h1><nav>';
        echo '<a href="/">Accueil</a><a href="/tournees">Tournées</a><a href="/rapports">Rapports</a>';
        echo '<a href="/pannes">Pannes</a><a href="/salaires">Salaires</a></nav></header>';
        echo '<main><h2>' . $safeTitle . '</h2>' . $content . '</main>';
        echo '<footer>TP S3 — PHP Flight MVC / SQLite</footer></body></html>';
    }

    public static function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function table(array $rows): string
    {
        if (!$rows) return '<p>Aucun resultat.</p>';
        $html = '<div class="table-wrap"><table><thead><tr>';
        foreach (array_keys($rows[0]) as $key) $html .= '<th>' . self::e($key) . '</th>';
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $value) $html .= '<td>' . self::e($value) . '</td>';
            $html .= '</tr>';
        }
        return $html . '</tbody></table></div>';
    }
}

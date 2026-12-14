<?php
declare(strict_types=1);

function legal(string $k): string
{
    static $defaults = [
        'company' => 'D&S Seveo', 'form' => 'SAS (société par actions simplifiée)', 'capital' => '5 000,00 €',
        'address' => '9 bis rue du Professeur Démons, 33140 Villenave d’Ornon', 'siret' => '107 658 965 00010', 'rcs' => 'R.C.S. Bordeaux 107 658 965',
        'vat' => 'FR81 107 658 965', 'director' => 'Damien, président', 'dpo_email' => '',
    ];
    $v = trim((string)(config('legal', [])[$k] ?? ''));
    if ($v === '' && $k === 'dpo_email') return (string)config('contact_email', '');
    return $v !== '' ? $v : ($defaults[$k] ?? '');
}

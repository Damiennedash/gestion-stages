<?php

return [
    'required'  => 'Le champ :attribute est obligatoire.',
    'email'     => 'Le champ :attribute doit être une adresse email valide.',
    'unique'    => 'Cette valeur est déjà utilisée.',
    'confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    'min'       => ['string' => 'Le champ :attribute doit contenir au moins :min caractères.'],
    'max'       => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.'],
    'string'    => 'Le champ :attribute doit être une chaîne de caractères.',
    'password'  => [
        'min'     => 'Le mot de passe doit contenir au moins :min caractères.',
        'letters' => 'Le mot de passe doit contenir au moins une lettre.',
        'mixed'   => 'Le mot de passe doit contenir des majuscules et des minuscules.',
        'numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        'symbols' => 'Le mot de passe doit contenir au moins un symbole.',
    ],
    'attributes' => [
        'name'            => 'nom complet',
        'email'           => 'adresse email',
        'password'        => 'mot de passe',
        'phone'           => 'téléphone',
        'numero_etudiant' => 'numéro étudiant',
        'filiere'         => 'filière',
        'niveau'          => 'niveau',
        'nom'             => 'nom de l\'entreprise',
        'secteur'         => 'secteur',
        'adresse'         => 'adresse',
        'ville'           => 'ville',
    ],
];

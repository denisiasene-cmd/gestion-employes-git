
<?php

function initialisationEmployes():array{

$employes = [
    0 => [
        "nom" => "sow",
        "prenom" => "ella",
        "matricule" => "mat1",
        "departement" => [ "code" => "dep0",
                        "nom" => "departement0"],
    
    subbordonne =>[1]
    ],

  
    1 => [
        "nom" => "si",
        "prenom" => "awa",
        "matricule" => "mat2",
        "departement" => ["code" => "dep1",
                         "nom" => "departement1" ],


    subbordonne =>[2,3]
    ],
    2 => [
        "nom" => "adame",
        "prenom" => "silla",
        "matricule" => "mat3",
        "departement" => ["code" => "dep2",
                         "nom" => "departement1"],

    
    subbordonne =>[2,3],
    ]
];
}








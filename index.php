<?php

$users = [
  ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'male'],
  ['name' => 'Giorgio', 'surname' => 'Picchio', 'gender' => 'male'],
  ['name' => 'Martina', 'surname' => 'Galassi', 'gender' => 'female'],
  ['name' => 'Fabio', 'surname' => 'Polli', 'gender' => 'NB']
];

foreach ($users as $user) {
    if ($user['gender'] == 'male') {
        echo "Buongiorno Sig. {$user['name']} {$user['surname']} \n";
    }else if ($user['gender'] == 'female') {
        echo "Buongiorno Sig.ra {$user['name']} {$user['surname']} \n";
    }else {
        echo "Buongiorno {$user['name']} {$user['surname']} \n";
    }
}


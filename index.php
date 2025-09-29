<?php
// Dati hotel
$hotels = [
    [
        'name' => 'Hotel Belvedere',
        'description' => 'Descrizione',
        'parking' => true,
        'vote' => 4,
        'distance_to_center' => 10.4,
    ],
    [
        'name' => 'Hotel Futuro',
        'description' => 'Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 2,
    ],
    [
        'name' => 'Hotel Rivamare',
        'description' => 'Descrizione',
        'parking' => false,
        'vote' => 1,
        'distance_to_center' => 1,
    ],
    [
        'name' => 'Hotel Bellavista',
        'description' => 'Descrizione',
        'parking' => false,
        'vote' => 5,
        'distance_to_center' => 5.5,
    ],
    [
        'name' => 'Hotel Milano',
        'description' => 'Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 50,
    ],
];


//parcheggio

$parking_requested = false;

if (isset($_GET['parking']) && $_GET['parking'] == 'on') {
    $parking_requested = true;
}

//controllo filtro per voto

$minimum_vote = 0;

if (isset($_GET['minimum-vote']) && is_numeric($_GET['minimum-vote']) && $_GET['minimum-vote'] > 0) {
    //se la richiesta è corretta setto il valore come il parametro
    $minimum_vote = (int)$_GET['minimum-vote'];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>

<body>

<header class="d-flex justify-content-center align-items-center text-bg-dark mb-2">
    <h1 class='text-center'>Scegli l'hotel perfetto per te</h1>
</header>
    <div class="container">

        <h2>Filtri</h2>
        <form action="" class="p-2">
    
            <div class="d-flex mb-4">
                <div class='form-control'>
                    <!-- PARCHEGGIO -->
                    <input type="checkBox" id="parking" name="parking">
                    <label for="parking">Presenza Parcheggio</label>
                </div>
                <div class="form-control">
                    <!-- VOTO -->
                    <input type="number" min="1" max="5" id="minimum-vote" name="minimum-vote">
                    <label for="minimum-vote">Voto</label>
                </div>
    
            </div>
    
    
            <button class="btn btn-success border border-dark">Filtra</button>
        </form>
        <hr>
    
    
        <div class="container-fluid">
            <table class='table table-striped'>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Descrizione</th>
                        <th>Parcheggio</th>
                        <th>Voto</th>
                        <th>Distanza dal centro</th>
                    </tr>
                </thead>
                <tbody>
    
                    <?php
                    foreach ($hotels as $hotel) {
                        //se l'utente ha richiesto il parcheggio mostriamo solo gli hotel con parcheggio;
    
                        if ($parking_requested) {
                            if (!$hotel['parking'] === true) {
                                continue;
                            }
                        }
    
                        if ($hotel['vote'] < $minimum_vote) {
                            continue;
                        }
    
    
                    ?>
                        <tr>
                            <td><?php echo $hotel['name'] ?></td>
                            <td><?php echo $hotel['description'] ?></td>
                            <td><?php echo $hotel['parking'] ?></td>
                            <td><?php echo $hotel['vote'] ?></td>
                            <td><?php echo $hotel['distance_to_center'] ?></td>
                        </tr>
    
                    <?php
    
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>


</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Hotels</title>
</head>
<body>
    
<div class="container mt-5">
    <form action="index.php" method="GET" class='d-flex align-items-center gap-2'>
        <input type="checkbox" name="parking" id="parking" 
            <?php echo (isset($_GET['parking'])) ? 'checked' : '' ?>>
        <label for='parking'>Parcheggio</label>

        <label for="vote">Voto</label>
        <select name="vote" id="vote" class="form-select w-50">
            <?php for($i = 1; $i <= 5; $i++) : ?>
                <option value="<?php echo $i ?>" 
                    <?php echo (isset($_GET['vote']) && $_GET['vote'] == $i) ? 'selected' : ''; ?>>
                    <?php echo $i ?>
                </option>
            <?php endfor; ?>
        </select> 
        <button type="submit" class="btn btn-primary">Filtra</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>
</div>
   
<div class="container mt-5">
    <table class="table table-striped">
        <thead>
           <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Parking</th>
            <th>Vote</th>
            <th>Distance KM</th>
           </tr>
        </thead>
        <tbody>
            <?php 
            $hotels = [
                [
                    'name' => 'Hotel Belvedere',
                    'description' => 'Hotel Belvedere Descrizione',
                    'parking' => true,
                    'vote' => 4,
                    'distance_to_center' => 10.4
                ],
                [
                    'name' => 'Hotel Futuro',
                    'description' => 'Hotel Futuro Descrizione',
                    'parking' => true,
                    'vote' => 2,
                    'distance_to_center' => 2
                ],
                [
                    'name' => 'Hotel Rivamare',
                    'description' => 'Hotel Rivamare Descrizione',
                    'parking' => false,
                    'vote' => 1,
                    'distance_to_center' => 1
                ],
                [
                    'name' => 'Hotel Bellavista',
                    'description' => 'Hotel Bellavista Descrizione',
                    'parking' => false,
                    'vote' => 5,
                    'distance_to_center' => 5.5
                ],
                [
                    'name' => 'Hotel Milano',
                    'description' => 'Hotel Milano Descrizione',
                    'parking' => true,
                    'vote' => 2,
                    'distance_to_center' => 50
                ],
            ];

            $filtered_hotels = $hotels;
            
            if(isset($_GET['parking']) || isset($_GET['vote'])) {
                $filtered_hotels = array_filter($hotels, function($hotel) {
                    $parking_condition = true;
                    $vote_condition = true;

                    if(isset($_GET['parking'])) {
                        $parking_condition = $hotel['parking'] === true;
                    }

                    if(isset($_GET['vote'])) {
                        $vote_condition = $hotel['vote'] >= intval($_GET['vote']);
                    }

                    return $parking_condition && $vote_condition;
                });
            }

            foreach($filtered_hotels as $hotel) {
                echo '<tr>';
                foreach($hotel as $key => $value) {
                    if($key === 'parking') {
                        echo $value ? "<td>Yes</td>" : "<td>No</td>";
                    } else {
                        echo "<td>$value</td>";
                    }
                }
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php
    include 'connect.php';

    $showResults = false;

    //check of op de knop is gedrukt
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['poll_option'])) {
        $option_id = $_POST['poll_option'];
        $sql_update = "UPDATE `optie` SET `stemmen` = `stemmen` + 1 WHERE `id` = :id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute([':id' => $option_id]);
        $showResults = true;
    }
    //haal poll en opties op
    $sql = "SELECT * FROM `poll`";
    $result = $pdo->query($sql);

    if ($result->rowCount() > 0) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<h2>" . htmlspecialchars($row['vraag']) . "</h2>";
        }
    } else {
        echo "No polls found.";
    }

    $sql_options = "SELECT * FROM `optie`";
    $result_options = $pdo->query($sql_options);
    $options = $result_options->fetchAll(PDO::FETCH_ASSOC);
?>
<!--formulier voor poll-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>De Poll</title>
</head>
<body>
    <?php if (!$showResults) { ?>
    <form method="POST">
        <?php
        //knoppen voor elke optie
            foreach ($options as $index => $option) {
                $id = "option" . ($index + 1);
                echo '<input type="radio" id="' . $id . '" name="poll_option" value="' . htmlspecialchars($option['id']) . '">';
                echo '<label for="' . $id . '">' . htmlspecialchars($option['optie']) . '</label><br>';
            }
        ?>
        <br>
        <input type="submit" value="Submit">
    </form>

    <?php } else { ?>
    <h3>Resultaten:</h3>
    <?php
    //haal alle stemmen op en toon ze
        $sql_results = "SELECT * FROM `optie` ORDER BY `stemmen` DESC";
        $result_results = $pdo->query($sql_results);
        $results = $result_results->fetchAll(PDO::FETCH_ASSOC);
        
        $totalStems = 0;
        foreach ($results as $result_option) {
            $totalStems += $result_option['stemmen'];
        }
        
        foreach ($results as $result_option) {
            echo '<p>' . htmlspecialchars($result_option['optie']) . ': ' . $result_option['stemmen'] . ' stemmen</p>';
        }
    ?>
    <br>
    <form method="POST">
        <input type="submit" value="Terug naar poll">
    </form>
    <?php } ?>
</body>
</html>


    <?php
    require __DIR__ . '/connect.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $bus_name = $_POST['bus_name'];
        $seats = $_POST['seats'];

        $query = "INSERT INTO exam_buses (bus_name,seats)
                VALUES (:bus_name,:seats)";


        $stmt = $pdo->prepare($query);


        $stmt->execute([
            ':bus_name' => $bus_name,
            ':seats' => $seats
        ]);


      
        $bus_id = $pdo->lastInsertId();


       
        $query = "INSERT INTO exam_cities (city_id, bus_id)
                VALUES (:city_id, :bus_id)";


        $stmt = $pdo->prepare($query);


        $stmt->execute([
            ':city_id' => $city_id,
            ':bus_id' => $bus_id
        ]);






        header("Location: index.php");
        exit();
    }
    $sql = "SELECT
                exam_buses.bus_id,
                exam_buses.bus_name,
                exam_buses.seats,
                exam_buses.city_id,
                exam_cities.city_name
            FROM exam_buses
         JOIN exam_cities 
            ON exam_buses.city_id= exam_cities.city_id
            ORDER BY exam_buses.city_id";
            




   
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    	<meta charset="utf-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1">
    	<title>bus</title>
    </head>
    <body>
    	<h1>Buses</h1>
    	<form method="POST">
            <label>bus_name</label>
            <input type="text" name="bus_name">


            <label>seats</label>
            <input type="number" name="seats">


            <label>city_id</label>
            <input type="number" name="city_id">



            <button type="submit" name="addBuses">Add Bus</button>
        </form>
        <h2>Busess</h2>


        <table border="1">
            <tr>
                <th>bus_name</th>
                <th>seats</th>
                <th>city_name</th>
               


            </tr>


            <?php foreach ($exam_buses as $buses) { ?>
                <tr>
                    <td><?= htmlspecialchars($buses['bus_id']) ?></td>
                    <td><?= htmlspecialchars($buses['bus_name']) ?></td>
                    <td><?= htmlspecialchars($buses['seats']) ?></td>
                    <td><?= htmlspecialchars($buses['city_id']) ?></td>


                            <button type="submit">add buses</button>
                        </form>


                    
                </tr>
            <?php } ?>
    </body>
    </html>

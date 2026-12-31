<?php 
require 'connect.php';
if (isset($_POST['add'])) {


    $hotelname = $_POST['text input'];
    $price= $_POST['number input'];
    $city_id = $_POST['number input'];
    

    // Insert hotel
    $query = "INSERT INTO exam_hotels (exam_hotels)
            VALUES (:exam_hotels, :price)";


    $stmt = $pdo->prepare($query);


    $stmt->execute([
        ':hotel_name' => $hotelName,
        ':price' => $price
    ]);


    // Get the newly generated exam_hotels
    $hoteID= $pdo->lastInsertId();

    exit();

$sql = "SELECT
            exam_hotels.hotels_name,
            exam_hotels.price,
            exam_hotels.city_name,
        


<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Revision</title>
</head>
<body>
<h1> hotels</h1>
<form method="POST">
	<label> hotel_name:</label>
	<input type="text" name="hotel_name">

	<label> price:</label>
	<input type="text" name="price">

	<label> city_name:</label>
	<input type="number" name="city_name" required>

	
	
</form>

<table border="1">
        <tr>
            <th>hotel_name</th>
            <th>price</th>
            <th>city_name</th>
            


            <th>Action:Edit</th>


            <th>Action:Delete</th>
        </tr>

	<table border="1">
        <tr>
            <th>hotel_name</th>
            <th>price</th>
            <th>city_name</th>
            

            <th>Action:Edit</th>


            <th>Action:Delete</th>
        </tr>
             <?php foreach ($movies as $movie) { ?>
            <tr>
                <td><?= htmlspecialchars($hotels['hotel_name']) ?></td>
                <td><?= htmlspecialchars($hotels['price']) ?></td>
                <td><?= htmlspecialchars($hotels['city_name']) ?></td>
                

                                <td>
                    <a href="edit.php?id=<?= $hotels['hotel-name'] ?>">Edit</a>
                </td>


                <td>
                    <form method="POST" action="delete.php">
                        <input type="hidden" name="hotel_name"
                            value="<?= $hotels['hotel_name'] ?>">


                        <button type="submit" name="deletehotels">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </table>

</body>
</html>
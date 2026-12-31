<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Hotels</h1>
<form method ="post" action="index.php">
  <label for="hotel_name">hotel_name:</label>
  <input type="text" id="hotel_name" name="hotelname"><br>
  <label for="price">price :</label>
  <input type="number" id="price" name="price"><br>
  <label for="city_id">city_id :</label>
  <input type="number" id="city_id" name="city_id"><br>
  <input type="button" value="submit">   
    <div class="cards">
        <?php foreach ($hotels as $hotels): ?>
            <div class="card">
                <p>hotel_name: <?= htmlspecialchars($hotels['hotel_name']) ?></p>
                <p>price: <?= htmlspecialchars($hotels['price']) ?></p>
                <p>city_name: <?= htmlspecialchars($hotels['city_name']) ?></p>
        
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>




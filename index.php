<?php 
require "connect.php";

$snackName = "";
$price = "";
$error = "";

 $read_sql = "SELECT * FROM exam_snacks";
  $result = $pdo->query($read_sql);
  $snacks = $result->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$snackName = trim($_POST['snackName']??"");
	$price = trim($_POST['price']??"");

	if($snackName === "" || strlen($snackName) > 100){
		$error = "Snack name is invalid";
	}elseif(!is_numeric($price) || $price === ""){
		$error = "Snack price is invalid";
	}else{
		$sql = "INSERT INTO exam_snacks (snackName, price) VALUES (?, ?)";
   		$stmt = $pdo->prepare($sql);

  		$stmt->execute([$snackName,$price]);

  		header("location:index.php");
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css">
	<title>Herald Canteen</title>
</head>
<body>
	<header>
		<h1>Herald Canteen</h1>
	</header>
	<main>
		<section class="add-section">
		<form method="post">
			<div class="form-input">	
			<label for="snackName">Snack Name: </label><input type="text" id="snackName" name="snackName" value="<?=htmlspecialchars($snackName)?>" required/>
			</div>
			<div class="form-input">	
			<label for="price">Price:</label> <input type="number" step="0.01" id="price" name="price" value="<?=htmlspecialchars($price)?>" required/>
			</div>
			<button type="submit">Add</button>
		</form>
		<?php if($error !== ""):?>
			<h3 class="error"><?=htmlspecialchars($error)?></h2>
		<?php endif;?>
	</section>
	<section class="display-section">
		<h2>Snacks Available at Herald Canteen</h2>
		<div class="card-container">
			<?php foreach($snacks as $snack):?>
				<div class="card">
					<span class="name-container">
					<span class="name"><i>Name: </i></span>
					<span class="ans">
				<?=htmlspecialchars($snack['snackName'])?></span></span>
				<span class="price-container">
					<span class="price"><i>Price: </i></span>
					<span class="ans">

				<?=htmlspecialchars($snack['price'])?>
					</span>
				</span>
			</div>
			<?php endforeach;?>
		</div>
	</section>
	</main>
</body>
</html>




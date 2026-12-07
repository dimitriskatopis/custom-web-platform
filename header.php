<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE-edge">
	<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1, maximum-scale=1, user-scalable=no">
	<link rel="stylesheet" type="text/css" href="style.css?<?php echo time(); ?>" >
	<link rel="stylesheet" type="text/css" href="style1.css?<?php echo time(); ?>">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css?<?php echo time(); ?>">
	<script src="js/bootstrap.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<!-------------------------back to top buttun ----------------------------------------->
	<script src="https://kit.fontawesome.com/a54d2cbf95.js"></script>
	<title>GIM-Music Therapy</title>
	<!------------------------------------Contact Form (reset inserted data and show pop up message)------------------------------------------->
	<script>
		function ajaxpost () {
			  // (A) GET FORM DATA
			  var form = document.getElementById("Contact1");
			  var data = new FormData(form);

			  // (B) AJAX REQUEST
			  // (B1) POST DATA TO SERVER, RETURN RESPONSE AS TEXT
			  fetch("connect.php", { method:"POST", body:data })
			  .then(res=>res.text())

			  // (B2) SHOW MESSAGE ON SERVER RESPONSE
			  .then((response) => {
			  	console.log(response);
			  	if (response == "OK") { alert("SUCCESSFUL! Contact Records Inserted ");}
			  	else { alert("FAILURE!"); }
			  	document.getElementById("Contact1").reset();
			  })


			  // (B3) OPTIONAL - HANDLE FETCH ERROR
			  .catch((err) => { console.error(err); });

			  // (C) PREVENT FORM SUBMIT
			  return false;
			}
		</script>
	</head>





	<!-------------------------------------Navbar--------------------------------->
	<body class="home">
		<div class="wrapper container wow fadeIn animated">
			<nav class="navbar  navbar-expand-lg py-3 ">
				<div class="container-fluid">
					<button 
					class="navbar-toggler"
					type="button" 
					data-bs-toggle="collapse" 
					data-bs-target="#navmenu"
					aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>


				<div class="collapse navbar-collapse" id="navmenu">
					<ul class="navbar-nav ms-auto fontstyle">
						<li class="nav-item">
							<a href="#About me" class="nav-link"><strong> About me </strong></a>
						</li>
						<li class="nav-item">
							<a href="#Music" class="nav-link"><strong>About GIM-Music Therapy</strong></a>
						</li>
						<li class="nav-item">
							<a href="#Contact" class="nav-link"><strong>Contact me</strong></a>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</div>




	<!--back to top-->

	<a href="#" class="to-top">
		<i class="fas fa-chevron-up"></i>
	</a>
	<script src="back-to-top.js"></script>
	
</body>
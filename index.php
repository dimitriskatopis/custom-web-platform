<?php include "header.php"; ?>


<body class="home">


	<!--------------------------------------------------Showcase-(Welcoming-message)----------------------------->

	<section class="text-dark p-4 text-center text-sm-start" style="background-image: url('img/music9.jpg'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover;">
		<div class="wrapper container wow fadeIn animated fontstyle">
			<div>
				<h2 class="fw-bold">DEMO NAME</h2>
				<h3>Music Therapy and Guided Imagery</h3><br>
				<h5>Are you interested in  self development or maybe need help with anxiety or stress? <br><br> You may understand yourself more deeply, and develop  strengths to help cope with life's challenges by working with music and imagery.
				</h5>
			</div>	
		</div>
	</section>

	<!--<section class="p-5" style="background-image: url(img/music2.jpg); background-repeat: no-repeat; background-attachment: fixed; 				background-size: 100% 100%;"></section>-->







	<!----------------------------------------------SECTION-(About me)-------------------------------------->

	<section id="About me" style="background-image: url('img/music6.jpg'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover;">
		<div class="wrapper container wow fadeIn animated">
			<div class="col-md p-4 fontstyle">
				<div class="image">
					<img class="style1" src="img/me.jpg">
				</div>
				<h2 class="fw-bold ">About me  </h2>
				<!----------      AUDIO GUITAR      -------------------->
				<audio controls class="audiplay">
					<source src="audio/guitar.mp3" type="audio/mp3">
					</audio>
					<script src="audio1.js" ></script>
					<!--------------------   Paragraphs aboute me        ---------------------->
					<p class="lh-base fw-semibold "><?php include('texts/aboutme1.txt'); ?></p>
					<br>
					<p class="lh-base fw-semibold "><?php include('texts/aboutme2.txt'); ?></p>
					<br>
					<p class="lh-base fw-semibold "><?php include('texts/aboutme3.txt'); ?></p>
					<br><br>
					<!----------------------LIST WITH DEGREES AND OTHERS      -------------------------------------------->
					<h5 class="fw-bold "><center>I can offer in-person sessions in Bucharest, Romania.</center></h5>
					<br>
					<h4 class="text-decoration-underline fw-bold "><center>Qualifications and training:</center></h4>
					<br>


					<table class="table fw-bold">
						<thead>
							<tr>
								<th scope="col">Degree:</th>
								<th scope="col">Further training:</th>
							</tr>
						</thead>
						<tbody class="table-group-divider">
							<tr>
								<td>Performer’s Degree, Skalkotas Conservatory, Athens</td>
								<td>•	Certificate Programme – Parent Counselling</td>
							</tr>
							<tr>
								<td>Counterpoint and Harmony Diploma, Skalkotas Conservatory, Athens</td>
								<td>•	Certificate Programme – Understanding Dementia</td>
							</tr>
							<tr>
								<td>European Civilisation Studies, Open University of Patras</td>
							</tr>
						</tbody>
						<thead>
							<tr>
								<th scope="col">Postgraduate degrees:</th>
							</tr>	
						</thead>
						<tbody class="table-group-divider">
							<tr>
								<td>World Music Studies, University of Sheffield, Sheffield</td>
							</tr>
							<tr>
								<td>Music Therapy, University of the West of England, Bristol</td>
							</tr>
						</tbody>
						<thead>
							<tr>
								<th scope="col">Post MA:</th>
							</tr>
						</thead>
						<tbody class="table-group-divider">
							<tr>
								<td>Advanced GIM Trainee </td>
							</tr>
						</tbody>
					</table>
					<br>

					<div class="row align-items-center justify-content-between">
						<div class="col-md p-2 ">
							<h4 class="text-decoration-underline fw-bold fontstyle1 "><center>Publications:</center></h4>
							<br>
							<p><center><strong>•DEMO N. (20**) Theories of attachment in musicotherapy. Case materials and Observations, Academia. </strong><a href="Documents/music-theory.pdf" target="_blank" style="font-size:16px;">Read here</a></center></p>
							<p><center><strong>•DEMO N. (20**) Mythology in Guided Imagery and Music (GIM): practitioners’ views on the use of myth in GIM.</strong></center></p>
							<p><center><strong>•DEMO N., Toumboulidis T. (20**) ‘Postgraduates collaborate in Ioannina, Greece’ ‘Greek Ancient Music΄,<br> Sheffield Ethnomusicology Newsletter.</strong></center></p>
							<br><br>
							<h4 class="text-decoration-underline fw-bold"><center>Professional Memberships and Practitioner Links: </center></h4>
							<br>
							<h5 class="fw-bold"><center>DEMO TEXT <a href="DEMO LINK" target="_blank" style="font-size: 19px;">DEMO LINK/</a></center></h5>
							<h5 class="fw-bold"><center>DEMO TEXT <a href="DEMO LINK" target="_blank" style="font-size:19px;">DEMO LINK/</a></center></h5>
						</div>
					</div>		
				</div>
			</section>

			<!--<section class="p-5" style="background-image: url(img/music3.jpg); background-repeat: no-repeat; background-attachment: fixed; 				background-size: 100% 100%;"></section>-->








			<!---------------------------------------------Section(Music-therapy)------------------------------------------------>
			<section id="Music" style="background-image: url('img/music6.jpg'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover; ">
				<div class="wrapper container wow fadeIn animated">

					<div class="col-md p-4 fontstyle">
						<h2 class="fw-bold">About GIM and Music Therapy</h2>
						<br>
						<h5 class="fw-semibold">What is Guided Imagery and Music</h5>
						<br>
						<p class="lh-base fw-semibold"><?php include('texts/music1.txt'); ?></p>
						<br>
						<p class="lh-base fw-semibold"><?php include('texts/music2.txt'); ?></p>
						<br>
						<h4 class="fw-semibold">What happens in a session?</h4>
						<br>
						<h5 class="fw-semibold">A Music Imagery Therapy session includes four stages:</h5>

						<ol class="list-group list-group-numbered">
							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<div class="fw-bold">Initial Share</div>
									You talk about yourself (how you are, what you feel you need).
								</div>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<div class="fw-bold">Guided Relaxation</div>
									You go into a deeply relaxed state using breath
								</div>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<div class="fw-bold">Journey with Music</div>
									Pre-recorded programmes of music are used (classical music). You describe your journey experience.
								</div>
							</li>

							<li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
									<div class="fw-bold">Return</div>
									You move from the deeply relaxed journey state back to a normal awake place 
								</div>
							</li>
						</ol>
						<br>
						<h5 class="fw-semibold">Music Imagery Therapy is especially helpful if you are:</h5>
						<ul class="list-group list-group-flush">
							<li class="list-group-item">•	Seeking support and clarity around times of change</li>
							<li class="list-group-item">•	Looking for a more creative, spiritual approach to your personal development</li>
							<li class="list-group-item">•	Suffering from stress, anxiety, depression </li>
							<li class="list-group-item">•	Recovering from the effects of trauma</li>
							<li class="list-group-item">•	A musician, artist or other creative, wanting to enhance your creativity</li>
						</ul>
						<br>
					</div>

				</div>
			</section>









			<!-------------------------------------------------Contact info----------------------------------------------------->
			<section id="Contact" style="background-image: url('img/music8.jpg'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover; ">
				<div class="wrapper container wow fadeIn animated">
					<div class="col-md p-5 fontstyle">
						<p class="fw-bold" style="background-color: #F1EBE8; display: table;">Email: DEMO EMAIL<br>Or use the form to contact me! </p>
						<form id="Contact1" class="row g-3" onsubmit="return ajaxpost()">
							<div class="col-md-6">
								<label for="Name" class="form-label"><strong>Name</strong></label>
								<input type="text" class="form-control" id="Name" name="Name" required>
							</div>
							<div class="col-md-8">
								<label for="emailinfo" class="form-label" ><strong>Email</strong></label>
								<input type="Email" class="form-control" id="emailinfo" name="Email" required>
							</div>
							<div class="col-md-4">
								<label for="phoneNumber" class="form-label"><strong>Phone number</strong></label>
								<input type="text" class="form-control" id="phoneNumber" name="phoneNumber">`
							</div>
							<div class="col-md-12">
								<label for="comments" class="form-label"><strong>Comments,questions?</strong></label>
								<textarea class="form-control" id="comments" rows="3" name="comments"></textarea>
							</div>
							<div class="col-md-12">
								<button type="submit" id="submit" class="btn btn-primary">Submit</button>
							</div>
						</form>
					</div>

				</div>
			</section>
		</body>
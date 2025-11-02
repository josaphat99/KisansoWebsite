<?php
	if($this->session->message_added)
	{
?>
		<script>
			Swal.fire({
				title: "Well done!",
				text: "Message sent successfully!",
				icon: "success"
			});
		</script>
<?php
	}
?>

<style>
    a{
        text-decoration: none;
        color:rgba(0,0,0,0.5);
    }
</style>

<section class="hero-wrap hero-wrap-2" style="background-image: url(<?=base_url('assets/public/images/banner-1.jpg')?>);height:400px" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs mb-2"><span class="mr-2"><a href=<?=site_url("home")?>>Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Contact us <i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-0 bread">Contact us</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12">
					<div class="wrapper">
						<div class="row mb-5">
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon bg-primar d-flex align-items-center justify-content-center" style="background-color:#B28A59">
										<span class="fa fa-map-marker"></span>
									</div>
									<div class="text">
										<small><span>Off Leopard Hill Road, Plot MB3587 
                                        Lusaka, Zambia </span></small>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon bg-secondar d-flex align-items-center justify-content-center" style="background-color:#0D3445">
										<span class="fa fa-phone"></span>
									</div>
									<div class="text">
										<small><span></span> <a href="tel:+260975467728">+260 975467728</a></small>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon bg-tertia d-flex align-items-center justify-content-center" style="background-color:rgb(0, 0, 100)">
										<span class="fa fa-paper-plane"></span>
									</div>
									<div class="text">
										<small><span></span> <a href="mailto:contact@kisanso-icfoundation.com"><span class="__cf_email__" data-cfemail="5c35323a331c2533292e2f352839723f3331">contact@kisanso-icfoundation.com</span></a></small>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon bg-quarternar d-flex align-items-center justify-content-center" style="background-color: #0D3445;">
										<span class="fa fa-facebook"></span>
									</div>
									<div class="text">
										<small><span></span> <a href="https://web.facebook.com/K.I.Children.Foundation">Kisanso International Children Foundation</a></small>
									</div>
								</div>
							</div>
						</div>
						<div class="row no-gutters">
							<div class="col-md-7">
								<div class="contact-wrap w-100 p-md-5 p-4 bg-light">
									<h3 class="mb-4" style="color:rgb(0, 0, 100);">Contact Us</h3>
									<form action="<?=site_url("contact")?>" method="POST" id="contactForm" name="contactForm" class="contactForm" style="padding-bottom:-100px">
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label class="labe" for="name" style="color:black">Full Name</label>
													<input type="text" class="form-control" name="fullname" id="name" placeholder="Name" required>
												</div>
											</div>
											<div class="col-md-6"> 
												<div class="form-group">
													<label class="labe" for="email" style="color:black">Email Address</label>
													<input type="email" class="form-control" name="email" id="email" placeholder="Email">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label class="labe" for="phone" style="color:black">Phone</label>
													<input type="text" class="form-control" name="phone" id="phone" placeholder="Phone number" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label class="labe" for="subject" style="color:black">Subject</label>
													<input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
												</div>
											</div>											
											<div class="col-md-12">
												<div class="form-group">
													<label class="labe" for="#" style="color:black">Message</label>
													<textarea name="message" class="form-control" id="message" cols="30" rows="4" placeholder="Message" required></textarea>
												</div>
											</div>
											<div class="col-md-12">
												<div class="form-group text-center">
													<input type="submit" value="Send Message" class="btn btn-primar" style="color:white;background-color:rgb(0, 0, 100);">
													<div class="submitting"></div>
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
							<div class="col-md-5 d-flex align-items-stretch">
                                <!-- <div style="height:100%" id="map" class="map"></div> -->
								<iframe style="height:100%;border:0px" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d109196.52329493054!2d28.36725243171538!3d-15.486531799687272!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s%20Off%20Leopard%20Hill%20Road%2C%20Plot%20MB3587%20Lusaka%2C%20Zambia!5e0!3m2!1sen!2szm!4v1750939693502!5m2!1sen!2szm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
							</div>
						</div>
					</div>
				</div>
				<!-- <div class="col-md-12">
					<div id="map" class="map"></div>
				</div> -->
			</div>
		</div>
	</section>
<?php
	if($this->session->volunteer_added)
	{
?>
		<script>
			Swal.fire({
				title: "Well done!",
				text: "You are now one of our Volunteers",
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

<section class="hero-wrap hero-wrap-2" style="background-image: url(<?=base_url('assets/public/images/banner-volunteer.jpg')?>);height:400px" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs mb-2"><span class="mr-2"><a href=<?=site_url("home")?>>Home <i class="ion-ios-arrow-forward"></i></a></span> / &nbsp;&nbsp;<span>Volunteers<i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-0 bread">Volunteers</h1>
            </div>
        </div>
    </div>
</section>

<!--Our team-->
<section class="ftco-section ftco-no-pt mt-5">
	<div class="container">
		<div class="row justify-content-center pb-5 mb-3">
			<div class="col-md-7 heading-section text-center ftco-animate">
				<span class="subheading">Volunteers</span>
				<h2 style="color: #B28A59;">Our Volunteers</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 col-lg-3">
				<div class="volunteer">
					<div class="img" style="background-image: url(<?=base_url('assets/public/images/teams-6.jpeg')?>);"></div>
					<div class="text text-3" style="background-color:#0D3445;">
						<h3 style="font-size:16px"><b>Yvonne Kumwimba</b></h3>
						<span>Founder & CEO</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="volunteer">
					<div class="img" style="background-image: url(<?=base_url('assets/public/images/teams-1.jpeg')?>);"></div>
					<div class="text text-2" style="background-color: #0D3445;">
						<h3>Olga Mbayi</h3>
						<span>Fundraising Manager</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="volunteer">
					<div class="img" style="background-image: url(<?=base_url('assets/public/images/teams-3.jpeg')?>);"></div>
					<div class="text text-3" style="background-color:#0D3445;">
						<h3>Raissah Kalamba</h3>
						<span>Accountant</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="volunteer">
					<div class="img" style="background-image: url(<?=base_url('assets/public/images/teams-4.jpeg')?>);"></div>
					<div class="text text-2" style="background-color: #0D3445;">
						<h3>Orriane Kamulete </h3>
						<span>Project Coordinator</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-hireme" style="background:#F0C986;">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-md-8 col-lg-8 d-flex align-items-center">
				<div class="w-100">
					<h2 style="color:#00043c">Best Way to Make a Difference in the Lives of Others</h2>
				</div>
			</div>
			<div class="col-md-4 col-lg-4 d-flex align-items-center justify-content-end">
				<p class="mb-0"><a href="<?=site_url('new_volunteer')?>" class="btn btn-white btn-outline-white">Become a volunteer</a></p>
			</div>
		</div>
	</div>
</section>
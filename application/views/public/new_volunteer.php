<?php
	if($this->session->volunteer_not_added)
	{
?>
		<script>
			Swal.fire({
				title: "Something went wrong",
				text: "Kindly check your information",
				icon: "warning"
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

    label,option{
        font-size:12px;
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
				<h2 style="color: #B28A59;">Become a Volunteer</h2>
                <small>Fill in the form below to become a volunteer</small>
			</div>
		</div>
		<div class="row">
            <div class="col-md-12">
                <h3 class="mb-5 text-center" style="color:rgb(0, 0, 100);"><b>New Volunteer Registration Form</b></h3>
                <form action="<?=site_url("new_volunteer")?>" method="POST" id="contactForm" name="contactForm" class="contactForm" style="padding-bottom:-100px" enctype="multipart/form-data">
                    <!--Personal information-->
                    <div class="contact-wrap w-100 p-md-5 p-4" style="background-color: #F9FAFB;">
                        <h5 class="mb-3" style="color:rgb(0, 0, 100);">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="name" style="color:black">Full Name</label>
                                        <input type="text" class="form-control input-field" name="fullname" id="name" placeholder="Name" required style="height:30px;">
                                    </div>
                                </div>  
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="name" style="color:black">Gender</label>
                                        <select name="gender" id="gender" class="form-control" required style="height:35px;">
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>                          
                                <div class="col-md-12"> 
                                    <div class="form-group">
                                        <label class="labe" for="email" style="color:black">Email Address</label>
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Email" style="height:30px;">
                                    </div>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="subject" style="color:black">Country</label>
                                        <input type="text" class="form-control" name="country" id="country" placeholder="Country" required style="height:30px;">
                                    </div>
                                </div>
                                                            
                            </div>
                            <div class="col-md-6">
                                 
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="subject" style="color:black">Date of Birth (Optional)</label>
                                        <input type="date" class="form-control" name="date_birth" id="date_birth" placeholder="Date of birth" style="height:30px;">
                                    </div>
                                </div>  
                               
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="subject" style="color:black">Phone number</label>
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone number" required style="height:30px;">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="subject" style="color:black">City</label>
                                        <input type="text" class="form-control" name="city" id="city" placeholder="City" required style="height:30px;">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="picture" style="color:black">Your picture</label>
                                        <input type="file" class="form-control" name="picture" id="picture" placeholder="Picture" required style="height:35px;">
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <br>
                    <!--Further details-->
                    <div class="contact-wrap w-100 p-md-5 p-4" style="background-color: #F9FAFB;">
                        <h5 class="mb-3" style="color:rgb(0, 0, 100);">Further details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="date_availability" style="color:black">When are you available to volunteer?</label>
                                        <input type="Date" class="form-control input-field" name="available_time" id="date_availability" placeholder="Date availability" required style="height:30px;">
                                    </div>
                                </div>  
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="commit_period" style="color:black">Skills & Experience</label>   
                                        <textarea name="skill_experience" id="skills" class="form-control" placeholder="Briefly describe any relevant skills or experience Languages you speak"></textarea>                                     
                                    </div>
                                </div>                                                                                     
                            </div>
                            <div class="col-md-6">
                                 
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="commit_period" style="color:black">How long can you commit?</label>
                                        <select name="commit_frequency" id="commit_period" class="form-control" required style="height:35px;">
                                        <option value=""></option>    
                                        <option value="One Time">One Time</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Yearly">Yearly</option>
                                        </select>
                                    </div>
                                </div>                                    
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="labe" for="kind_activities" style="color:black">What kind of activities would you like to help with?</label>
                                        <select name="activity" id="kind_activities" class="form-control" required style="height:35px;">
                                            <option value=""></option>        
                                            <option value="Working with children">Working with children</option>
                                            <option value="Admin support">Admin support</option>
                                            <option value="Fundraising">Fundraising</option>
                                            <option value="Outreach">Outreach</option>
                                        </select>
                                    </div>
                                </div>  
                            </div>                            
                        </div>
                    </div>
                    <br>
                    <div class="col-md-12 text-center">

                        <small> 
                            I agree to the <a style="color:rgba(0,0,255,0.7)" href="<?=site_url('policies')?>">organization's volunteer policies</a> and allow the use of photos/videos of me for promotional purposes. <br>
                            I understand that a background check may be required for certain roles.
                        </small>      
                        <input type="checkbox" class="form-check-input" required>            
                    </div>
                    <br>
                    <div class="col-md-12">
                        <div class="form-group text-center">
                            <input type="submit" value="Submit" class="btn btn-primar" id="submit_btn" style="color:white;background-color: rgb(0, 0, 100);;border-radius:0">
                            <div class="submitting"></div>
                        </div>
                    </div>
                </form>
            </div>
		</div>
	</div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
  $(function(){
   $("#submit_btn").click(function(e){
        // e.preventDefault();

        // Swal.fire({
        //     title: "Warning",
        //     text: "This form is under technical maintenance! Kindly try again later",
        //     icon: "warning"
        // });
   })  
  })
</script>
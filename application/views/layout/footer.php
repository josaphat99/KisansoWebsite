<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<?php
    if(isset($home_page_active))
    {
?>
    <script>
        $(function(){
            $('#home_page').addClass('active');
        })
    </script>
<?php
    }else{
?>
    <script>
        $(function(){
            $('#home_page').removeClass('active');
        })
    </script>
<?php
    }
?>
<?php
    if(isset($about_page_active))
    {
?>
    <script>
        $(function(){
            $('#about_page').addClass('active');
        })
    </script>
<?php
    }else{
?>
    <script>
        $(function(){
            $('#about_page').removeClass('active');
        })
    </script>
<?php
    }
?>
<?php
    if(isset($contact_page_active))
    {
?>
    <script>
        $(function(){
            $('#contact_page').addClass('active');
        })
    </script>
<?php
    }else{
?>
    <script>
        $(function(){
            $('#contact_page').removeClass('active');
        })
    </script>
<?php
    }
?>

<?php
    if(isset($volunteer_page_active))
    {
?>
    <script>
        $(function(){
            $('#volunteer_page').addClass('active');
        })
    </script>
<?php
    }else{
?>
    <script>
        $(function(){
            $('#volunteer_page').removeClass('active');
        })
    </script>
<?php
    }
?>

<footer class="footer" style="color:#fff;background-color:#00043c; padding-bottom:0 ;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4 mb-md-0">
                <h2 class="footer-heading">Kisanso.</h2>
                <p>Every child deserves love, protection, and education regardless of their gender, background, or physical abilities.</p>
                <ul class="ftco-footer-social p-0">
                    <li class="ftco-animate"><a href="https://web.facebook.com/K.I.Children.Foundation" target="_blank" data-toggle="tooltip" data-placement="top" title="Facebook"><span class="fa fa-facebook"></span></a></li>
                    <li class="ftco-animate"><a href="https://www.instagram.com/kisanso_intl_chdren_foundation?igsh=MW90anFtNzU2YzE4cg==" target="_blank" data-toggle="tooltip" data-placement="top" title="Instagram"><span class="fa fa-instagram"></span></a></li>
                    <li class="ftco-animate"><a href="#" data-toggle="tooltip" data-placement="top" title="Twitter"><span class="fa fa-twitter"></span></a></li>
                </ul>
                <p><a href="<?=site_url('new_volunteer')?>" class="btn btn-white btn-outline-white">Become a volunteer</a></p>
            </div>

            <div class="col-md-6 col-lg-3 pl-lg-5 mb-4 mb-md-0">
                <h2 class="footer-heading">Quick Links</h2>
                <ul class="list-unstyled">
                    <li><a href="<?=site_url('user/index')?>" class="py-2 d-block">Home</a></li>
                    <li><a href="<?=site_url('user/about')?>" class="py-2 d-block">About</a></li>
                    <!-- <li><a href="<?=site_url('user/index')?>" class="py-2 d-block">Objectives</a></li> -->
                    <li><a href="<?=site_url('user/volunteer')?>" class="py-2 d-block">Volunteer</a></li>
                    <li><a href="<?=site_url('user/contact')?>" class="py-2 d-block">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-6 col-lg-5 mb-4 mb-md-0">
                <h2 class="footer-heading">Contact Us</h2>
                <div class="block-23 mb-3">
                    <ul>
                        <li><span class="icon fa fa-map"></span><span class="text">
                        KISANSO International Children Foundation
                        Off Leopard Hill Road, Plot MB3587 
                        Lusaka, Zambia 
                        </span></li>
                        <li><a href="tel:+260975467728"><span class="icon fa fa-phone"></span><span class="text">+260 975467728</span></a></li>
                        <li><a href="mailto:contact@kisanso-icfoundation.com"><span class="icon fa fa-paper-plane"></span><span style="" class="text">contact@kisanso-icfoundation.com</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-12 text-center">
                <p class="copyright">
                    Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | made by neuroTech Inc.
                </p>
            </div>
        </div>
    </div>
</footer>
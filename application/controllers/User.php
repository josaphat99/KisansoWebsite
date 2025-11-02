<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Crud');

        $this->load->view('layout/head');
        $this->load->view('layout/navbar');
    }
	public function index()
	{
        $d = [
            "home_page_active" => true
        ];

		$this->load->view('public/index',$d);
        $this->load->view('layout/footer');
        $this->load->view('layout/js');        
	}

    public function about()
    {
        $d = [
            "about_page_active" => true
        ];

        $this->load->view('public/about',$d);
        $this->load->view('layout/footer');
        $this->load->view('layout/js');  
    }

    public function contact()
    {
        if(count($_POST) <= 0)
        {
            $d = [
                "contact_page_active" => true
            ];

            $this->load->view('public/contact',$d);
            $this->load->view('layout/footer');
            $this->load->view('layout/js');  
        }else{
            $person_id = null;
            $message_added = false;
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $email_check = $this->Crud->get_data_desc('person',['email'=>$email],1);
            $phone_check = $this->Crud->get_data_desc('person',['phone'=>$phone],1);

            if(count($email_check) <= 0 && count($phone_check) <= 0)
            {
                $data = [
                    'fullname' => $this->input->post('fullname'),
                    'email' => $email,
                    'phone' => $phone,
                    'type' => 'visitor',
                ];

                //>>>>>>>>>Add to person>>>>>>>>>>>>
                $this->Crud->add_data('person',$data);
                $person = $this->Crud->get_data_desc('person');
                
                $person_id = count($person) > 0? $person[0]->id:null;
            }else{
                if(count($email_check) > 0)
                {
                    $person_id = $email_check[0]->id;
                }else{
                    $person_id = $phone_check[0]->id;
                }
            }           
            
            if($person_id != null)
            {
                $d = [
                    "subject" => $this->input->post('subject'),
                    "message" => $this->input->post('message'),
                    'person_id' => $person_id,
                ];

                $this->Crud->add_data('message',$d);
                $message_added = true;
            }

            if($message_added)
            {
                $this->session->set_flashdata(['message_added'=>true]);
            }

            redirect("contact");
        }
    }

    public function volunteer()
    {
        $volunteer = $this->Crud->get_data_desc('person',["type"=>"volunteer"]);

        $d = [
            "volunteer" => $volunteer,
            "volunteer_page_active" => true
        ];

        $this->load->view('public/volunteer',$d);
        $this->load->view('layout/footer');
        $this->load->view('layout/js');  
    }

    public function new_volunteer()
    {
        if(count($_POST) <= 0)
        {

            $d = [
                "volunteer_page_active" => true
            ];

            $this->load->view('public/new_volunteer',$d);
            $this->load->view('layout/footer');
            $this->load->view('layout/js');  
        }else{
            $person_id = null;
            $volunteer_added = false;
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $email_check = $this->Crud->get_data_desc('person',['email'=>$email],1);
            $phone_check = $this->Crud->get_data_desc('person',['phone'=>$phone],1);
            

            if(count($email_check) <= 0 && count($phone_check) <= 0)
            {   
                //check if image has been sent
                if($_FILES['picture']['name'] != null) 
                {
                    $fichier = 'fichier'.md5(time())."_".$_FILES['picture']['name'];

                    move_uploaded_file($_FILES['picture']['tmp_name'], './assets/public/images/volunteers/'.$fichier);

                    $data = [
                        'fullname' => $this->input->post('fullname'),
                        'email' => $email,
                        'phone' => $phone,
                        'date_birth' => $this->input->post('date_birth'),
                        'gender' => $this->input->post('gender'),
                        'country' => $this->input->post('country'),
                        'city' => $this->input->post('city'),
                        'picture' => $fichier,
                        'type' => 'volunteer',
                    ];

                    //>>>>>>>>>Add to person>>>>>>>>>>>>
                    $this->Crud->add_data('person',$data);
                    $person = $this->Crud->get_data_desc('person');
                    
                    $person_id = count($person) > 0? $person[0]->id:null;
                }
            }else{
                if(count($email_check) > 0)
                {
                    $person_id = $email_check[0]->id;
                }else{
                    $person_id = $phone_check[0]->id;
                }                
            }           
            
            if($person_id != null)
            {
                $d = [
                    "available_time" => $this->input->post('available_time'),
                    "commit_frequency" => $this->input->post('commit_frequency'),
                    "skill_experience" => $this->input->post('skill_experience'),
                    "activity" => $this->input->post('activity'),
                    'person_id' => $person_id,
                ];

                $this->Crud->add_data('volunteer',$d);
                $volunteer_added = true;
            }

            if($volunteer_added)
            {
                $this->session->set_flashdata(['volunteer_added'=>true]);
                redirect("volunteer");
            }else{
                $this->session->set_flashdata(['volunteer_not_added'=>true]);
                 redirect("new_volunteer");
            }
           
        }
    }
}

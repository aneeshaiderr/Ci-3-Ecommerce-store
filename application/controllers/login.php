 <?php
defined('BASEPATH') OR exit("No direct script allowed");
class Login extends CI_Controller{
      public function __construct(){
    parent::__construct();
    if(!empty($this->session->userdata('login_id'))){
        redirect('checkout');
    }
    $this->load->model('loginModel');

}
public function index(){

$this->form_validation->set_rules('email', 'email', 'required|trim|valid_email');
$this->form_validation->set_rules('password', 'password', 'required|trim|min_length[6]');
if($this->form_validation->run()){
    $post = $this->input->post();
$check =$this->loginModel->auth($post);
if($check){
redirect('checkout');
}else{
    $this->session->set_flashdata('errMsg','Wrong Credentials');
    redirect('login');
}
}else{
      $this->load->view('front/login');
}

}
}

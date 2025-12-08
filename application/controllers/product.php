<?php
defined('BASEPATH') OR exit("No direct script allowed");
class Product extends CI_Controller{
public function __construct(){
    parent::__construct();
    $this->load->model('categoryModel');
    $this->load->model('productModel');
}
    public function index(){

$this->form_validation->set_rules('pro_id', 'product id', 'required|trim');
$this->form_validation->set_rules('category', 'category', 'required|trim');
$this->form_validation->set_rules('pro_name', 'product name', 'required|trim');
$this->form_validation->set_rules('brand', 'brand', 'required|trim');
$this->form_validation->set_rules('featured', 'featured', 'required|trim');
$this->form_validation->set_rules('highlights', 'highlights', 'required|trim');
$this->form_validation->set_rules('description', 'description', 'required|trim');
$this->form_validation->set_rules('stock', 'stock', 'required|trim');
$this->form_validation->set_rules('mrp', 'mrp', 'required|trim');
$this->form_validation->set_rules('selling_price', 'selling price', 'required|trim');
$this->form_validation->set_rules('status', 'status', 'required|trim');
if(empty($_FILES['pro_main_image']['name'])){
$this->form_validation->set_rules('pro_main_image', 'pro image', 'required|trim');
}
if($this->form_validation->run()){
$post = $this->input->post();
    $config['upload_path'] ='./uploads/';
$config['allowed_types'] ='*';
$this->load->library('upload', $config);

$this->upload->do_upload('pro_main_image');
$data = $this->upload->data();
$post['pro_main_image'] =$data['raw_name'].$data['file_ext'];
$check = $this->productModel->add_product($post);
if($check){
    $this->session->set_flashdata('succcMsg', 'Product added successfully');
    redirect('product');
}else{
    $this->session->set_flashdata('errMsg','Product failed to add');
    redirect('product');
}
}else{
   if($this->session->userdata('pro_id') != ''){
    $pro_id = $this->session->userdata('pro_id');
    }else{
          $pro_id = mt_rand(11111,99999);
    $this->session->set_userdata('pro_id', $pro_id);
    }
     $data['categories'] = $this->categoryModel->all_category();
     $data['pro_id'] = $pro_id;
    $this->load->view('product',$data);
}
    }
    public function product_by_cat($slug, $slug2 = null){
        if(!empty($slug) && !empty($slug2)){
            $slug = $slug2;
        }else{
            $slug = $slug;
        }

   $cate_id =  $this->productModel->fetch_cat($slug);
   $product = $this->productModel->fetch_product($cate_id);

    }
 }

?>


<?php
defined('BASEPATH') OR exit("No direct script allowed");
class Cart extends CI_Controller{
public function __construct(){
    parent::__construct();
    $this->load->model('cartModel');

}
    public function index(){

        $data['cart'] = $this->cartModel->get_cart();
           $data['total'] = $this->cartModel->get_total();

        $this->load->view('front/cart', $data);
    }
    public function add_to_cart(){
        $post =$this->input->post();
        $check=$this->cartModel->add_to_cart($post);
        if($check){
        $this->session->set_flashdata('succcMsg', 'Product added to cart');
    redirect('cart');
        }else{
            $this->session->set_flashdata('errMsg', 'Product already added to cart');
            redirect('cart');
        }
    }
    public function cart_update(){
        $post = $this->input->post();
        $check=$this->cartModel->cart_update($post);
        if($check){
        $this->session->set_flashdata('succcMsg', 'Cart update successfully');
    redirect('cart');
        }else{
            $this->session->set_flashdata('errMsg', 'Cart not updated');
            redirect('cart');
        }

    }
    public function delete_product($pro_id){
        $check =$this->cartModel->delete_product($pro_id);
        if($check){
           $this->session->set_flashdata('succcMsg', 'Product removed successfully');
            redirect('cart');
        }
    }
}

<?php

?>
<!doctype html>
<html lang="en">


<head>

        <meta charset="utf-8"/>
        <title>Dashboard | Tocly - Admin & Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
                <base href="<?= base_url() ?>">
                <?php $this->load->view('links');?>


                    </head>

                <?php $this->load->view('header');?>



            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                    <?php if($this->session->flashdata('succcMsg')): ?>
                                            <div class="alert alert-success">
                                                <?= $this->session->flashdata('succcMsg'); ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if($this->session->flashdata('errMsg')): ?>
                                            <div class="alert alert-danger">
                                                <?= $this->session->flashdata('errMsg'); ?>
                                            </div>
                                        <?php endif; ?>
                                    <div class="col-xl-12">
                                        <div class="card">
                                            <div class="card-header border-0 align-items-center d-flex pb-0">
                                                <h4 class="card-title mb-0 flex-grow-1">Product</h4>
                                    <a href="javascript: void(0);" class="btn btn-primary waves-effect waves-light btn-sm">View More <i class="mdi mdi-arrow-right ms-1"></i></a>
                                                                </div>

                                                </div>

                                 <div class="card-body">
                                        <h5 class="card-title">Floating labels</h5>
                                        <p class="card-title-desc">Create beautifully simple form labels that float over your input fields.</p>

                                       <?= form_open_multipart(); ?>
                                            <div class="row">
                                                  <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="" name="pro_id" readonly value="<?= set_value('pro_id',$pro_id) ?>" placeholder="">
                                                        <label for="floatingFirstnameInput">Product ID</label>
                                                    </div>
                                                    <?= form_error('pro_id') ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" onchange="get_categories(this.value)" name="category" id="floatingSelectGrid">
                                                            <option value="" selected>Select</option>
                                                        <?php foreach($categories as  $value){?>
                                                               <option value="<?= $value->cate_id ?>" ><?= $value->cate_name ?></option>
                                                      <?php  }?>

                                                        </select>
                                                        <label for="floatingSelectGrid">Category</label>
                                                    </div>
                                                    <?= form_error('category') ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select subcat" name="sub_category" id="floatingSelectGrid">
                                                            <option value="" selected>Select</option>


                                                        </select>
                                                        <label for="floatingSelectGrid">Sub Category</label>
                                                    </div>
                                                    <?= form_error('sub_category') ?>
                                                    </div>
                                                     <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="" name="pro_name" placeholder="">
                                                        <label for="floatingFirstnameInput">Product name</label>
                                                    </div>
                                                    <?= form_error('pro_name') ?>
                                                </div>
                                                  <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="" name="brand" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Brand</label>
                                                    </div>
                                                    <?= form_error('brand') ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" name="featured" id="floatingSelectGrid">
                                                            <option value="" selected>Select</option>
                                                            <option value="1">Deal of the month </option>
                                                            <option value="0">New arrival</option>

                                                        </select>
                                                        <label for="floatingSelectGrid">Featured</label>
                                                    </div>
                                                     <?= form_error('featured') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <textarea class="form-select" name="highlights" id="floatingSelectGrid">


                                                        </textarea>
                                                        <label for="floatingSelectGrid">Highlights</label>
                                                    </div>
                                                     <?= form_error('highlights') ?>
                                                </div>
                                                  <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <textarea class="form-select" name="description" id="floatingSelectGrid">


                                                        </textarea>
                                                        <label for="floatingSelectGrid">Description</label>
                                                    </div>
                                                     <?= form_error('description') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="" name="stock" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Stock</label>
                                                    </div>
                                                    <?= form_error('stock') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="" name="mrp" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Mrp</label>
                                                    </div>
                                                    <?= form_error('mrp') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="" name="selling_price" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Selling Price</label>
                                                    </div>
                                                    <?= form_error('selling_price') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="" name="meta_title" placeholder="">
                                                        <label for="floatingFirstnameInput">Meta Title</label>
                                                    </div>
                                                    <?= form_error('meta_title') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="" name="meta_keywords" placeholder="">
                                                        <label for="floatingFirstnameInput">Meta keyword</label>
                                                    </div>
                                                    <?= form_error('meta_keywords') ?>
                                                </div>
                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="" name="meta_desc" placeholder="">
                                                        <label for="floatingFirstnameInput">Meta Discription</label>
                                                    </div>
                                                    <?= form_error('meta_desc') ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="file" class="form-control" id="" name="pro_main_image" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Image</label>
                                                    </div>
                                                    <?= form_error('pro_main_image') ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="file" class="form-control" id="" name="gallery_image" placeholder="">
                                                        <label for="floatingFirstnameInput">Product Gallery Image</label>
                                                    </div>
                                                    <?= form_error('gallery_image') ?>
                                                </div>


                                                 <div class="col-md-6">
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" name="status" id="floatingSelectGrid">
                                                            <option value="" selected>Select</option>
                                                            <option value="1">Active</option>
                                                            <option value="0">Deactive</option>

                                                        </select>
                                                        <label for="floatingSelectGrid">Status</label>
                                                    </div>
                                                     <?= form_error('status') ?>
                                                </div>
                                                </div>
                                                <div>
                                                <button type="submit" class="btn btn-primary w-md">Submit</button>
                                            </div>
                                      <?= form_close(); ?>
                                    </div>

                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>

                    </div>

                </div>

  <?php $this->load->view('footer');?>


<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Permission;


class Brand extends BaseController
{

    protected $permission;
    protected $validation;
    protected $session;
    protected $crop;
    private $module_name = 'Brand';

    public function __construct()
    {
        $this->permission = new Permission();
        $this->validation = \Config\Services::validation();
        $this->session = \Config\Services::session();
        $this->crop = \Config\Services::image();
    }

    public function index()
    {
        $isLoggedIn = $this->session->isLoggedIn;
        $role_id = $this->session->role;
        if (!isset($isLoggedIn) || $isLoggedIn != TRUE) {
            return redirect()->to(site_url('Admin/login'));
        }else {
            $shopId = $this->session->shopId;
            $brandTable = DB()->table('brand');
            $data['brand'] = $brandTable->where('sch_id',$shopId)->get()->getResult();

            $data['menu'] = view('Admin/menu_stock');
            // All Permissions
            //$perm = array('create','read','update','delete','mod_access');
            $perm = $this->permission->module_permission_list($role_id, $this->module_name);
            foreach($perm as $key=>$val){
                $data[$key] = $this->permission->have_access($role_id, $this->module_name, $key);
            }
            echo view('Admin/header');
            echo view('Admin/sidebar');
            if ($data['mod_access'] == 1) {
            echo view('Admin/Brand/list',$data);
            }else {
                echo view('no_permission');
            }
            echo view('Admin/footer');
        }
    }

    public function create(){
        $isLoggedIn = $this->session->isLoggedIn;
        $role_id = $this->session->role;
        if (!isset($isLoggedIn) || $isLoggedIn != TRUE) {
            return redirect()->to(site_url('Admin/login'));
        }else {
            $shopId = $this->session->shopId;
            $data['action'] = base_url('Admin/Brand/create_action');

            $data['menu'] = view('Admin/menu_stock');
            // All Permissions
            //$perm = array('create','read','update','delete','mod_access');
            $perm = $this->permission->module_permission_list($role_id, $this->module_name);
            foreach($perm as $key=>$val){
                $data[$key] = $this->permission->have_access($role_id, $this->module_name, $key);
            }
            echo view('Admin/header');
            echo view('Admin/sidebar');
            if ($data['create'] == 1) {
                echo view('Admin/Brand/create',$data);
            }else {
                echo view('no_permission');
            }
            echo view('Admin/footer');
        }
    }

    public function create_action(){
        $shopId = $this->session->shopId;
        $userId = $this->session->userId;

        $data['name'] = $this->request->getPost('name');
        $data['sch_id'] = $shopId;
        $data['createdBy'] = $userId;
        $data['createdDtm'] = date('Y-m-d h:i:s');

        $this->validation->setRules([
            'name' => ['label' => 'Name', 'rules' => 'required'],
        ]);

        if ($this->validation->run($data) == FALSE) {
            print '<div class="alert alert-danger alert-dismissible" role="alert">' . $this->validation->listErrors() . ' <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
        }else{
            if (!empty($_FILES['image']['name'])){
                $target_dir = FCPATH . '/uploads/brand_image/';
                if(!file_exists($target_dir)){
                    mkdir($target_dir,0777);
                }

                //old image unlink
//                $old_img = get_data_by_id('image','users','user_id',$data['user_id']);
//                if (!empty($old_img)){
//                    unlink($target_dir.''.$old_img);
//                }

                //new image uplode
                $pic = $this->request->getFile('image');
                $namePic = $pic->getRandomName();
                $pic->move($target_dir,$namePic);
                $pro_nameimg = 'brand_'.$pic->getName();
                $this->crop->withFile($target_dir.''.$namePic)->fit(300, 300, 'center')->save($target_dir.''.$pro_nameimg);
                unlink($target_dir.''.$namePic);
                $data['image'] = $pro_nameimg;
            }

            $brandTable = DB()->table('brand');
            if ($brandTable->insert($data)){
                print '<div class="alert alert-success alert-dismissible" role="alert"> Crate data successfully  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
            }else{
                print '<div class="alert alert-danger alert-dismissible" role="alert"> something went wrong  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
            }
        }
    }

    public function update($id){
        $isLoggedIn = $this->session->isLoggedIn;
        $role_id = $this->session->role;
        if (!isset($isLoggedIn) || $isLoggedIn != TRUE) {
            return redirect()->to(site_url('Admin/login'));
        }else {
            $shopId = $this->session->shopId;
            $brandTable = DB()->table('brand');
            $data['brand'] = $brandTable->where('brand_id',$id)->get()->getRow();
            $data['action'] = base_url('Admin/Brand/update_action');

            $data['menu'] = view('Admin/menu_stock');
            // All Permissions
            //$perm = array('create','read','update','delete','mod_access');
            $perm = $this->permission->module_permission_list($role_id, $this->module_name);
            foreach($perm as $key=>$val){
                $data[$key] = $this->permission->have_access($role_id, $this->module_name, $key);
            }
            echo view('Admin/header');
            echo view('Admin/sidebar');
            if ($data['update'] == 1) {
                echo view('Admin/Brand/update',$data);
            }else {
                echo view('no_permission');
            }
            echo view('Admin/footer');
        }
    }

    public function update_action(){
        $shopId = $this->session->shopId;
        $userId = $this->session->userId;

        $data['brand_id'] = $this->request->getPost('brand_id');
        $data['name'] = $this->request->getPost('name');
        $data['updatedBy'] = $userId;

        $this->validation->setRules([
            'name' => ['label' => 'Name', 'rules' => 'required'],
        ]);

        if ($this->validation->run($data) == FALSE) {
            print '<div class="alert alert-danger alert-dismissible" role="alert">' . $this->validation->listErrors() . ' <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
        }else{
            if (!empty($_FILES['image']['name'])){
                $target_dir = FCPATH . '/uploads/brand_image/';
                if(!file_exists($target_dir)){
                    mkdir($target_dir,0777);
                }

                //old image unlink
                $old_img = get_data_by_id('image','users','user_id',$data['user_id']);
                if (!empty($old_img)){
                    unlink($target_dir.''.$old_img);
                }

                //new image uplode
                $pic = $this->request->getFile('image');
                $namePic = $pic->getRandomName();
                $pic->move($target_dir,$namePic);
                $pro_nameimg = 'brand_'.$pic->getName();
                $this->crop->withFile($target_dir.''.$namePic)->fit(300, 300, 'center')->save($target_dir.''.$pro_nameimg);
                unlink($target_dir.''.$namePic);
                $data['image'] = $pro_nameimg;
            }

            $brandTable = DB()->table('brand');
            if ($brandTable->where('brand_id',$data['brand_id'])->update($data)){
                print '<div class="alert alert-success alert-dismissible" role="alert"> Update data successfully  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
            }else{
                print '<div class="alert alert-danger alert-dismissible" role="alert"> something went wrong  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
            }
        }
    }








}
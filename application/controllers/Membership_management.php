<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Restserver\Libraries\REST_Controller;

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Membership_management extends REST_Controller
{
    public function __construct($config='rest'){

        parent::__construct($config);

        $this->ut = (new Utils);

        $this->ut->cors2();

        $this->load->model(['GenModel', 'Members_model']);

    }




    public function categories_get($id=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if($id){$row=$this->Members_model->get_category($c['org'],(int)$id);return $row?$this->response(['status' => true, 'message' => 'Category retrieved.', 'data' => $row], 200):$this->response(['status' => false, 'message' => 'Category not found.'], 404);}
        return $this->response(['status' => true, 'message' => 'Categories retrieved.', 'data' => $this->Members_model->list_categories($c['org'])], 200);
    }
    public function categories_post()
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('name', 'Category name', 'trim|required|max_length[100]');
        if ($this->form_validation->run() === false) return $this->response(['status' => false, 'message' => validation_errors()], 403);

        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;if(empty($p['name']))return $this->response(['status' => false, 'message' => 'name is required.'], 422);
        $data=['organization_id'=>$c['org'],'name'=>trim($p['name']),'description'=>$p['description']??null,'color'=>$p['color']??null,'sort_order'=>(int)($p['sort_order']??0),'is_default'=>0,'status'=>'ACTIVE','created_by'=>$c['user']];
        $id=$this->Members_model->create_category($data);return $id?$this->response(['status' => true, 'message' => 'Category created.', 'data' => ['id'=>$id]], 201):$this->response(['status' => false, 'message' => 'Unable to create category.'], 500);
    }
    public function category_update_post($id=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if(!$this->Members_model->get_category($c['org'],(int)$id))return $this->response(['status' => false, 'message' => 'Category not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;$data=array_intersect_key($p,array_flip(['name','description','color','sort_order','status']));$data['updated_by']=$c['user'];
        $this->Members_model->update_category($c['org'],(int)$id,$data);return $this->response(['status' => true, 'message' => 'Category updated.'], 200);
    }
    public function category_delete_post($id=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $ok=$this->Members_model->delete_category($c['org'],(int)$id);return $ok?$this->response(['status' => true, 'message' => 'Category deleted.'], 200):$this->response(['status' => false, 'message' => 'Category cannot be deleted or was not found.'], 409);
    }
    public function approvals_get($id=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if($id){$r=$this->Members_model->get_approval($c['org'],(int)$id,$c['branch']);return $r?$this->response(['status' => true, 'message' => 'Approval retrieved.', 'data' => $r], 200):$this->response(['status' => false, 'message' => 'Approval not found.'], 404);}
        $status=$this->input->get('status',true);return $this->response(['status' => true, 'message' => 'Approvals retrieved.', 'data' => $this->Members_model->approval_list($c['org'],$c['branch'],$status)], 200);
    }
    public function approval_action_post($id=null,$action=null)
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('rejection_reason', 'Rejection reason', 'trim|max_length[500]');
        $this->form_validation->set_rules('remarks', 'Remarks', 'trim|max_length[1000]');
        if ($this->form_validation->run() === false) return $this->response(['status' => false, 'message' => validation_errors()], 403);

        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $c = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $r=$this->Members_model->get_approval($c['org'],(int)$id,$c['branch']);if(!$r)return $this->response(['status' => false, 'message' => 'Approval not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;
        if($action==='approve')$status='APPROVED';
        elseif($action==='reject')$status='REJECTED';
        elseif($action==='cancel')$status='CANCELLED';
        else return $this->response(['status' => false, 'message' => 'Invalid approval action.'], 422);
        if($status==='REJECTED' && empty($p['rejection_reason']))return $this->response(['status' => false, 'message' => 'rejection_reason is required.'], 422);
        $changed=$this->Members_model->process_approval($c['org'],(int)$id,$c['user'],$status,$p['rejection_reason']??null,$p['remarks']??null,$c['branch']);
        return $changed?$this->response(['status' => true, 'message' => 'Approval request '.$status.'.'], 200): $this->response(['status' => false, 'message' => 'Request was already processed or could not be updated.'], 409);
    }
}

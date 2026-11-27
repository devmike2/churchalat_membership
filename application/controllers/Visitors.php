<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Restserver\Libraries\REST_Controller;

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Visitors extends REST_Controller
{
    public function __construct($config='rest'){

        parent::__construct($config);

        $this->ut = (new Utils);

        $this->ut->cors2();

        $this->load->model(['GenModel', 'Members_model']);

    }




    public function index_get($id=null)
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
        if($id){$v=$this->Members_model->get_visitor($c['org'],(int)$id,$c['branch']);return $v?$this->response(['status' => true, 'message' => 'Visitor retrieved.', 'data' => $v], 200):$this->response(['status' => false, 'message' => 'Visitor not found.'], 404);}
        $f=['search'=>$this->input->get('search',true),'follow_up_status'=>$this->input->get('follow_up_status',true)];
        return $this->response(['status' => true, 'message' => 'Visitors retrieved.', 'data' => $this->Members_model->list_visitors($c['org'],$c['branch'],$f)], 200);
    }
    public function index_post()
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('branch_id', 'Branch ID', 'trim|required|integer');
        $this->form_validation->set_rules('first_name', 'First name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('last_name', 'Last name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|required|in_list[MALE,FEMALE,OTHER]');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('first_visit_date', 'First visit date', 'trim|required');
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
        ] : false;if(!$c)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);$_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;
        foreach(['branch_id','first_name','last_name','gender','phone','first_visit_date'] as $k)if(empty($p[$k]))return $this->response(['status' => false, 'message' => $k.' is required.'], 422);
        $d=['organization_id'=>$c['org'],'branch_id'=>$c['branch']?:$p['branch_id'],'first_name'=>trim($p['first_name']),'middle_name'=>$p['middle_name']??null,'last_name'=>trim($p['last_name']),'gender'=>strtoupper($p['gender']),'phone'=>trim($p['phone']),'email'=>$p['email']??null,'address'=>$p['address']??null,'date_of_birth'=>$p['date_of_birth']??null,'marital_status'=>strtoupper($p['marital_status']??'SINGLE'),'occupation'=>$p['occupation']??null,'first_visit_date'=>$p['first_visit_date'],'invited_by_member_id'=>$p['invited_by_member_id']??null,'visit_purpose'=>$p['visit_purpose']??null,'follow_up_status'=>'PENDING','remarks'=>$p['remarks']??null,'created_by'=>$c['user']];
        $id=$this->Members_model->create_visitor($d);return $id?$this->response(['status' => true, 'message' => 'Visitor registered.', 'data' => ['id'=>$id]], 201):$this->response(['status' => false, 'message' => 'Unable to register visitor.'], 500);
    }
    public function update_post($id=null)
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
        if(!$this->Members_model->get_visitor($c['org'],(int)$id,$c['branch']))return $this->response(['status' => false, 'message' => 'Visitor not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;$allowed=['first_name','middle_name','last_name','gender','phone','email','address','date_of_birth','marital_status','occupation','first_visit_date','invited_by_member_id','visit_purpose','remarks'];
        $d=array_intersect_key($p,array_flip($allowed));if(isset($d['gender']))$d['gender']=strtoupper($d['gender']);if(isset($d['marital_status']))$d['marital_status']=strtoupper($d['marital_status']);
        $this->Members_model->update_visitor($c['org'],(int)$id,$d,$c['branch']);return $this->response(['status' => true, 'message' => 'Visitor updated.'], 200);
    }
    public function follow_up_post($id=null)
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('follow_up_status', 'Follow-up status', 'trim|required|in_list[PENDING,CONTACTED,VISITED,CONVERTED,CLOSED]');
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
        if(!$this->Members_model->get_visitor($c['org'],(int)$id,$c['branch']))return $this->response(['status' => false, 'message' => 'Visitor not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;$allowed=['PENDING','CONTACTED','VISITED','CONVERTED','CLOSED'];$s=strtoupper($p['follow_up_status']??'');
        if(!in_array($s,$allowed,true))return $this->response(['status' => false, 'message' => 'Invalid follow_up_status.'], 422);
        $this->Members_model->update_visitor($c['org'],(int)$id,['follow_up_status'=>$s,'remarks'=>$p['remarks']??null],$c['branch']);return $this->response(['status' => true, 'message' => 'Visitor follow-up updated.', 'data' => ['follow_up_status'=>$s]], 200);
    }
    public function convert_post($id=null)
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('membership_category_id', 'Membership category', 'trim|required|integer');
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
        $v=$this->Members_model->get_visitor($c['org'],(int)$id,$c['branch']);if(!$v)return $this->response(['status' => false, 'message' => 'Visitor not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;foreach(['membership_category_id'] as $k)if(empty($p[$k]))return $this->response(['status' => false, 'message' => $k.' is required.'], 422);
        if(!$this->Members_model->category_exists((int)$p['membership_category_id'],$c['org']))return $this->response(['status' => false, 'message' => 'Invalid membership category.'], 422);
        if($this->Members_model->duplicate_member($c['org'],$v->phone,$v->email))return $this->response(['status' => false, 'message' => 'A member with this phone number or email already exists.'], 409);
        $m=['organization_id'=>$c['org'],'branch_id'=>$v->branch_id,'membership_category_id'=>(int)$p['membership_category_id'],'membership_number'=>'CA'.date('ymd').strtoupper(substr(bin2hex(random_bytes(4)),0,8)),'first_name'=>$v->first_name,'middle_name'=>$v->middle_name,'last_name'=>$v->last_name,'gender'=>$v->gender,'date_of_birth'=>$v->date_of_birth,'marital_status'=>$v->marital_status,'email'=>$v->email,'phone'=>$v->phone,'occupation'=>$v->occupation,'date_joined'=>date('Y-m-d'),'membership_status'=>'PENDING','created_by'=>$c['user']];
        $memberId=$this->Members_model->create_member($m);
        if(!$memberId)return $this->response(['status' => false, 'message' => 'Unable to convert visitor.'], 500);
        $this->Members_model->update_visitor($c['org'],(int)$id,['follow_up_status'=>'CONVERTED','converted_member_id'=>$memberId],$c['branch']);
        return $this->response(['status' => true, 'message' => 'Visitor converted to pending member.', 'data' => ['member_id'=>$memberId,'membership_number'=>$m['membership_number']]], 201);
    }
}

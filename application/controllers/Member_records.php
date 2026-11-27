<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Restserver\Libraries\REST_Controller;

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Member_records extends REST_Controller
{
    private $tables = [
        'addresses' => 'ca_member_addresses',
        'contacts' => 'ca_member_contacts',
        'notes' => 'ca_member_notes',
        'tags' => 'ca_member_tags'
    ];

    public function __construct($config='rest'){

        parent::__construct($config);

        $this->ut = (new Utils);

        $this->ut->cors2();

        $this->load->model(['GenModel', 'Members_model']);

    }





    public function index_get($memberId=null,$type=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false; if(!$ctx)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if(!$this->Members_model->get_member($ctx['org'], (int)$memberId, $ctx['branch']))return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        if(!isset($this->tables[$type]))return $this->response(['status' => false, 'message' => 'Unknown record type.'], 404);
        return $this->response(['status' => true, 'message' => 'Records retrieved.', 'data' => $this->Members_model->scoped_rows($this->tables[$type],(int)$memberId)], 200);
    }

    public function index_post($memberId=null,$type=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false; if(!$ctx)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if(!$this->Members_model->get_member($ctx['org'], (int)$memberId, $ctx['branch']))return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        if(!isset($this->tables[$type]))return $this->response(['status' => false, 'message' => 'Unknown record type.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST; unset($p['id'],$p['member_id'],$p['created_at'],$p['updated_at']);
        if($type==='addresses' && empty($p['address_line_1']))return $this->response(['status' => false, 'message' => 'address_line_1 is required.'], 422);
        if($type==='contacts' && (empty($p['first_name'])||empty($p['last_name'])||empty($p['contact_type'])||empty($p['relationship'])||empty($p['phone'])))return $this->response(['status' => false, 'message' => 'Contact name, type, relationship and phone are required.'], 422);
        if($type==='notes' && empty($p['note']))return $this->response(['status' => false, 'message' => 'note is required.'], 422);
        if($type==='tags' && empty($p['tag_name']))return $this->response(['status' => false, 'message' => 'tag_name is required.'], 422);
        if($type==='notes')$p['created_by']=$ctx['user'];
        if($type==='tags')$p['organization_id']=$ctx['org'];
        $p['member_id']=(int)$memberId;
        $id=$this->Members_model->insert_member_child($this->tables[$type],$p);
        return $id ? $this->response(['status' => true, 'message' => 'Record created.', 'data' => ['id'=>$id]], 201) : $this->response(['status' => false, 'message' => 'Unable to create record.'], 500);
    }

    public function update_post($memberId=null,$type=null,$recordId=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false; if(!$ctx)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if(!$this->Members_model->get_member($ctx['org'], (int)$memberId, $ctx['branch']))return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        if(!isset($this->tables[$type]))return $this->response(['status' => false, 'message' => 'Unknown record type.'], 404);
        $table=$this->tables[$type];
        if(!$this->Members_model->scoped_row($table,(int)$recordId,(int)$memberId))return $this->response(['status' => false, 'message' => 'Record not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST; unset($p['id'],$p['member_id'],$p['organization_id'],$p['created_by'],$p['created_at'],$p['updated_at']);
        $changed=$this->Members_model->update_member_child($table,(int)$recordId,(int)$memberId,$p);
        return $this->response(['status' => true, 'message' => 'Record updated.', 'data' => ['affected_rows'=>$changed]], 200);
    }

    public function delete_post($memberId=null,$type=null,$recordId=null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'org' => $user_rec->organization_id,
            'branch' => $user_rec->branch_id ?? null,
            'user' => $this->ut->cid()
        ] : false; if(!$ctx)return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if(!$this->Members_model->get_member($ctx['org'], (int)$memberId, $ctx['branch']))return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        if(!isset($this->tables[$type]))return $this->response(['status' => false, 'message' => 'Unknown record type.'], 404);
        $deleted=$this->Members_model->delete_member_child($this->tables[$type],(int)$recordId,(int)$memberId);
        return $deleted ? $this->response(['status' => true, 'message' => 'Record deleted.'], 200) : $this->response(['status' => false, 'message' => 'Record not found.'], 404);
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Restserver\Libraries\REST_Controller;

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Members extends REST_Controller
{
    public function __construct($config='rest'){
        parent::__construct($config);
        $this->ut = (new Utils);
        $this->ut->cors2();
        $this->load->model(['GenModel', 'MembersModel']);

    }
    public function index_get()
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response([
            'status' => false, 
            'message' => 'Unauthorized or missing organization context.'
        ], 401);
        $page = max(1, (int) $this->input->get('page'));
        $limit = min(100, max(1, (int) ($this->input->get('limit') ?: 20)));
        $filters = [
            'search' => $this->input->get('search', true),
            'membership_status' => $this->input->get('status', true),
            'gender' => $this->input->get('gender', true),
            'membership_category_id' => $this->input->get('category', true),
            'date_joined_from' => $this->input->get('start_date', true),
            'date_joined_to' => $this->input->get('end_date', true)
        ];
        $result = $this->MemberModel->list_members($ctx['organization_id'], $ctx['branch_id'], $filters, $limit, ($page - 1) * $limit);
        return $this->response([
            'status' => true, 
            'message' => 'Members retrieved.', 
            'data' => $result['items'],
            'total' => $result['total'],
        ], 200);
    }

    public function index_post()
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('branch_id', 'Branch ID', 'trim|required|integer');
        $this->form_validation->set_rules('category', 'Membership category', 'trim|required|integer');
        $this->form_validation->set_rules('first_name', 'First name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('last_name', 'Last name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|required|in_list[MALE,FEMALE,OTHER]');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|max_length[30]');
        if ($this->form_validation->run() === false) return $this->response(['status' => false, 'message' => validation_errors()], 403);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response(['status' => false, 'message' => 'Unauthorized User.'], 401);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;
        foreach (['branch_id','category','first_name','last_name','gender','phone'] as $key) {
            if (empty($p[$key])) return $this->response(['status' => false, 'message' => "The {$key} field is required."], 422);
        }
        $branchId = $ctx['branch_id'] ?: (int) $p['branch_id'];
        if (!$this->MembersModel->category_exists((int)$p['category'], $ctx['organization_id']))
            return $this->response([
                'status' => false, 
                'message' => 'Invalid or inactive membership category.'], 422);
        if ($this->MembersModel->duplicate_member($ctx['organization_id'], trim($p['phone']), $p['email'] ?? null))
            return $this->response(['status' => false, 'message' => 'A member with this phone number or email already exists in this organization.'], 409);

        $member = [
            'organization_id' => $ctx['organization_id'], 'branch_id' => $branchId,
            'membership_category_id' => (int)$p['membership_category_id'],
            'membership_number' => !empty($p['membership_number']) ? trim($p['membership_number']) : ('CA'.date('ymd').strtoupper(substr(bin2hex(random_bytes(4)),0,8))),
            'title' => $p['title'] ?? null, 'first_name' => trim($p['first_name']),
            'middle_name' => $p['middle_name'] ?? null, 'last_name' => trim($p['last_name']),
            'gender' => strtoupper($p['gender']), 'date_of_birth' => $p['date_of_birth'] ?? null,
            'marital_status' => strtoupper($p['marital_status'] ?? 'SINGLE'),
            'email' => $p['email'] ?? null, 'phone' => trim($p['phone']),
            'occupation' => $p['occupation'] ?? null, 'date_joined' => $p['date_joined'] ?? date('Y-m-d'),
            'date_baptized' => $p['date_baptized'] ?? null,
            'membership_status' => 'PENDING', 'profile_photo' => $p['profile_photo'] ?? null,
            'notes' => $p['notes'] ?? null, 'created_by' => $ctx['user_id']
        ];
        $profile = isset($p['profile']) && is_array($p['profile']) ? $p['profile'] : null;
        $address = isset($p['address']) && is_array($p['address']) ? $p['address'] : null;
        $contact = isset($p['contact']) && is_array($p['contact']) ? $p['contact'] : null;
        $id = $this->MemberModel->create_member($member, $profile, $address, $contact);
        if (!$id) return $this->response(['status' => false, 'message' => 'Unable to create member.'], 500);
        return $this->response(['status' => true, 'message' => 'Member created and awaiting approval.', 'data' => ['id' => $id, 'membership_number' => $member['membership_number'], 'membership_status' => 'PENDING']], 201);
    }

    public function detail_get($id = null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $member = $this->MemberModel->get_member($ctx['organization_id'], (int)$id, $ctx['branch_id']);
        if (!$member) return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        return $this->response(['status' => true, 'message' => 'Member retrieved.', 'data' => $member], 200);
    }

    public function update_post($id = null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $existing = $this->MemberModel->get_member($ctx['organization_id'], (int)$id, $ctx['branch_id']);
        if (!$existing) return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;
        $allowed = ['membership_category_id','title','first_name','middle_name','last_name','gender','date_of_birth','marital_status','email','phone','occupation','date_joined','date_baptized','profile_photo','notes'];
        $data = array_intersect_key($p, array_flip($allowed));
        if (isset($data['membership_category_id']) && !$this->MemberModel->category_exists((int)$data['membership_category_id'], $ctx['organization_id']))
            return $this->response(['status' => false, 'message' => 'Invalid or inactive membership category.'], 422);
        if (isset($data['gender'])) $data['gender'] = strtoupper($data['gender']);
        if (isset($data['marital_status'])) $data['marital_status'] = strtoupper($data['marital_status']);
        $data['updated_by'] = $ctx['user_id'];
        $this->MemberModel->update_member($ctx['organization_id'], (int)$id, $data, $ctx['branch_id']);
        return $this->response(['status' => true, 'message' => 'Member updated.', 'data' => $this->MemberModel->get_member($ctx['organization_id'], (int)$id, $ctx['branch_id'])], 200);
    }

    public function delete_post($id = null)
    {
        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        if (!$this->MemberModel->get_member($ctx['organization_id'], (int)$id, $ctx['branch_id']))
            return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        $this->MemberModel->update_member($ctx['organization_id'], (int)$id, ['membership_status' => 'INACTIVE', 'updated_by' => $ctx['user_id']], $ctx['branch_id']);
        return $this->response(['status' => true, 'message' => 'Member deactivated.'], 200);
    }

    public function status_post($id = null)
    {
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $this->form_validation->set_data($_POST);
        $this->form_validation->set_rules('membership_status', 'Membership status', 'trim|required|in_list[VISITOR,PENDING,ACTIVE,INACTIVE,TRANSFERRED,SUSPENDED,DECEASED]');
        if ($this->form_validation->run() === false) return $this->response(['status' => false, 'message' => validation_errors()], 403);

        $message = [
            'status' => false,
            'message' => 'not allowed'
        ];
        $this->ut->vet($message);
        $user_rec = Utils::getCurrentUserRec();
        $ctx = (!empty($user_rec) && !empty($user_rec->organization_id)) ? [
            'organization_id' => $user_rec->organization_id,
            'branch_id' => $user_rec->branch_id ?? null,
            'user_id' => $this->ut->cid()
        ] : false;
        if (!$ctx) return $this->response(['status' => false, 'message' => 'Unauthorized or missing organization context.'], 401);
        $_POST = !empty($_POST) ? $_POST : Utils::getContents();
        $_POST = $this->security->xss_clean($_POST);
        $p = $_POST;
        $allowed = ['VISITOR','PENDING','ACTIVE','INACTIVE','TRANSFERRED','SUSPENDED','DECEASED'];
        $status = strtoupper($p['membership_status'] ?? '');
        if (!in_array($status, $allowed, true)) return $this->response(['status' => false, 'message' => 'Invalid membership status.'], 422);
        if (!$this->MemberModel->get_member($ctx['organization_id'], (int)$id, $ctx['branch_id'])) return $this->response(['status' => false, 'message' => 'Member not found.'], 404);
        $this->MemberModel->update_member($ctx['organization_id'], (int)$id, ['membership_status' => $status, 'updated_by' => $ctx['user_id']], $ctx['branch_id']);
        return $this->response(['status' => true, 'message' => 'Membership status updated.', 'data' => ['membership_status' => $status]], 200);
    }
}

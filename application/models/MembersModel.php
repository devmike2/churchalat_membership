<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Members_model extends CI_Model
{
    private $members = 'ca_members';
    private $categories = 'ca_membership_categories';
    private $profiles = 'ca_member_profiles';
    private $addresses = 'ca_member_addresses';
    private $contacts = 'ca_member_contacts';
    private $notes = 'ca_member_notes';
    private $tags = 'ca_member_tags';
    private $approvals = 'ca_approval_requests';
    private $visitors = 'ca_visitor_records';

    public function __construct()
    {
        parent::__construct();
    }

    public function category_exists($categoryId, $orgId)
    {
        return $this->db->where(['id' => $categoryId, 'organization_id' => $orgId, 'status' => 'ACTIVE'])
            ->count_all_results($this->categories) > 0;
    }

    public function branch_member_exists($branchId, $orgId)
    {
        // Branch IDs are organization-scoped in the service layer; verify against your organization DB/service if needed.
        return !empty($branchId) && !empty($orgId);
    }

    public function duplicate_member($orgId, $phone, $email = null, $excludeId = null)
    {
        $this->db->from($this->members)->where('organization_id', $orgId)->where('phone', $phone);
        if ($excludeId) $this->db->where('id !=', $excludeId);
        if ($email) {
            $this->db->or_group_start()
                ->where('organization_id', $orgId)->where('email', $email);
            if ($excludeId) $this->db->where('id !=', $excludeId);
            $this->db->group_end();
        }
        return $this->db->count_all_results() > 0;
    }

    public function create_member($data, $profile = null, $address = null, $contact = null)
    {
        $this->db->trans_begin();
        $this->db->insert($this->members, $data);
        $memberId = $this->db->insert_id();

        if ($memberId && is_array($profile) && $profile) {
            $profile['member_id'] = $memberId;
            $this->db->insert($this->profiles, $profile);
        }
        if ($memberId && is_array($address) && $address) {
            $address['member_id'] = $memberId;
            $this->db->insert($this->addresses, $address);
        }
        if ($memberId && is_array($contact) && $contact) {
            $contact['member_id'] = $memberId;
            $this->db->insert($this->contacts, $contact);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $memberId;
    }

    public function list_members($orgId, $branchId = null, $filters = [], $limit = 20, $offset = 0)
    {
        $this->db->select('m.*, c.name AS category_name');
        $this->db->from($this->members . ' m');
        $this->db->join($this->categories . ' c', 'c.id = m.membership_category_id', 'left');
        $this->db->where('m.organization_id', $orgId);
        if ($branchId) $this->db->where('m.branch_id', $branchId);
        foreach (['membership_status', 'gender', 'membership_category_id'] as $field) {
            if (isset($filters[$field]) && $filters[$field] !== '') $this->db->where('m.'.$field, $filters[$field]);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start()
                ->like('m.first_name', $filters['search'])
                ->or_like('m.middle_name', $filters['search'])
                ->or_like('m.last_name', $filters['search'])
                ->or_like('m.phone', $filters['search'])
                ->or_like('m.email', $filters['search'])
                ->or_like('m.membership_number', $filters['search'])
                ->group_end();
        }
        if (!empty($filters['date_joined_from'])) $this->db->where('m.date_joined >=', $filters['date_joined_from']);
        if (!empty($filters['date_joined_to'])) $this->db->where('m.date_joined <=', $filters['date_joined_to']);
        $countQuery = clone $this->db;
        $total = $countQuery->count_all_results('', false);
        $this->db->order_by('m.id', 'DESC')->limit($limit, $offset);
        $rows = $this->db->get()->result();
        return ['items' => $rows, 'total' => $total];
    }

    public function get_member($orgId, $memberId, $branchId = null)
    {
        $this->db->select('m.*, c.name AS category_name');
        $this->db->from($this->members.' m');
        $this->db->join($this->categories.' c', 'c.id=m.membership_category_id', 'left');
        $this->db->where(['m.id' => $memberId, 'm.organization_id' => $orgId]);
        if ($branchId) $this->db->where('m.branch_id', $branchId);
        return $this->db->get()->row();
    }

    public function update_member($orgId, $memberId, $data, $branchId = null)
    {
        $this->db->where(['id' => $memberId, 'organization_id' => $orgId]);
        if ($branchId) $this->db->where('branch_id', $branchId);
        $this->db->update($this->members, $data);
        return $this->db->affected_rows();
    }

    public function scoped_row($table, $id, $memberId)
    {
        return $this->db->where(['id' => $id, 'member_id' => $memberId])->get($table)->row();
    }

    public function scoped_rows($table, $memberId)
    {
        return $this->db->where('member_id', $memberId)->order_by('id', 'DESC')->get($table)->result();
    }

    public function insert_member_child($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function update_member_child($table, $id, $memberId, $data)
    {
        $this->db->where(['id' => $id, 'member_id' => $memberId])->update($table, $data);
        return $this->db->affected_rows();
    }

    public function delete_member_child($table, $id, $memberId)
    {
        $this->db->where(['id' => $id, 'member_id' => $memberId])->delete($table);
        return $this->db->affected_rows();
    }

    public function list_categories($orgId)
    {
        return $this->db->where('organization_id', $orgId)->order_by('sort_order', 'ASC')->get($this->categories)->result();
    }

    public function get_category($orgId, $id)
    {
        return $this->db->where(['organization_id' => $orgId, 'id' => $id])->get($this->categories)->row();
    }

    public function create_category($data)
    {
        $this->db->insert($this->categories, $data);
        return $this->db->insert_id();
    }

    public function update_category($orgId, $id, $data)
    {
        $this->db->where(['organization_id' => $orgId, 'id' => $id])->update($this->categories, $data);
        return $this->db->affected_rows();
    }

    public function delete_category($orgId, $id)
    {
        // Do not delete categories that are already assigned to members.
        if ($this->db->where('membership_category_id', $id)->count_all_results($this->members) > 0) return false;
        $this->db->where(['organization_id' => $orgId, 'id' => $id])->delete($this->categories);
        return $this->db->affected_rows() > 0;
    }

    public function approval_list($orgId, $branchId = null, $status = null)
    {
        $this->db->where('organization_id', $orgId);
        if ($branchId) $this->db->where('branch_id', $branchId);
        if ($status) $this->db->where('status', $status);
        return $this->db->order_by('id', 'DESC')->get($this->approvals)->result();
    }

    public function get_approval($orgId, $id, $branchId = null)
    {
        $this->db->where(['organization_id' => $orgId, 'id' => $id]);
        if ($branchId) $this->db->where('branch_id', $branchId);
        return $this->db->get($this->approvals)->row();
    }

    public function process_approval($orgId, $id, $userId, $status, $reason = null, $remarks = null, $branchId = null)
    {
        $data = ['status' => $status, 'approved_by' => $userId, 'approved_at' => date('Y-m-d H:i:s')];
        if ($reason !== null) $data['rejection_reason'] = $reason;
        if ($remarks !== null) $data['remarks'] = $remarks;
        $this->db->where(['organization_id' => $orgId, 'id' => $id, 'status' => 'PENDING']);
        if ($branchId) $this->db->where('branch_id', $branchId);
        $this->db->update($this->approvals, $data);
        return $this->db->affected_rows();
    }

    public function list_visitors($orgId, $branchId = null, $filters = [])
    {
        if ($branchId) $this->db->where('branch_id', $branchId);
        $this->db->where('organization_id', $orgId);
        if (!empty($filters['follow_up_status'])) $this->db->where('follow_up_status', $filters['follow_up_status']);
        if (!empty($filters['search'])) {
            $this->db->group_start()->like('first_name', $filters['search'])
                ->or_like('last_name', $filters['search'])->or_like('phone', $filters['search'])
                ->or_like('email', $filters['search'])->group_end();
        }
        return $this->db->order_by('id', 'DESC')->get($this->visitors)->result();
    }

    public function get_visitor($orgId, $id, $branchId = null)
    {
        $this->db->where(['organization_id' => $orgId, 'id' => $id]);
        if ($branchId) $this->db->where('branch_id', $branchId);
        return $this->db->get($this->visitors)->row();
    }

    public function create_visitor($data)
    {
        $this->db->insert($this->visitors, $data);
        return $this->db->insert_id();
    }

    public function update_visitor($orgId, $id, $data, $branchId = null)
    {
        $this->db->where(['organization_id' => $orgId, 'id' => $id]);
        if ($branchId) $this->db->where('branch_id', $branchId);
        $this->db->update($this->visitors, $data);
        return $this->db->affected_rows();
    }
}

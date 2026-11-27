<?php defined('BASEPATH') OR exit('No direct script access allowed');
class GenModel extends CI_Model
{
    public function __construct(){
        $this->ut = (new Utils);
    }
    public function create($table,array $data)
    {
        $this->db->insert($table,$data);
        return $this->db->insert_id();
    }
    public function update($table,array $data, $where)
    {
        if(is_array($data) && $where){
            $this->db
            ->where($where)
            ->update($table,$data);
            return $this->db->affected_rows();
        }
    }
    
    public function delete($table,array $where)
    {
        if(is_array($where)){
            $this->db
            ->where($where)
            ->delete($table);
            return $this->db->affected_rows();
        }
    }
    public function fetch_multi($table,$where,$select=NULL,$orderBy=NULL,$limit = NULL,$offset = null,$search =null,$group=NULL)
    {
        if($where){
            if($limit) $this->db->limit($limit);
            if($offset) $this->db->offset($offset);
            if($select) $this->db->select($select);
            if($orderBy) $this->db->order_by($orderBy);
            else $this->db->order_by('id','desc');
            if($group) $this->db->group_by($group);
            $this->db->where($where);
            if ($search) {
                $this->db->group_start();
                $this->db->like('firstname', $search);
                $this->db->or_like('lastname', $search);
                $this->db->or_like('email', $search);
                $this->db->group_end();
            }
            return $this->db->get($table)->result();
        }
    }
    public function fetch_single($table,array $where, $select = NULL,$orderBy=NULL)
    {
        if(is_array($where)){
            if($orderBy){
                $this->db->order_by($orderBy);
            }
            if($select){
                $this->db->select($select);
            }
            return $this->db
                        ->where($where)
                        ->get($table)->row();
        }
    }
   
    
    public function query($query){
        $mask = "\\";
        // $query = str_replace('-',' ',$query);
        $query = str_replace("''",' ',$query);
        $query = str_replace($mask,' ',$query);
        // $query = str_replace("/",' ',$query);
        return $this->db->query($query)->row();
    }
    public function query_update($query){
        $this->db->query($query);
        return $this->db->affected_rows(); // returns number of rows updated
    }
    public function fetchProfile(){
        $folder = base_url().$this->upload_path.'profiles/';
        $folder_logo = base_url().$this->upload_path.'logos/';
        $tbl = Utils::tblUser;
        $tblRole = Utils::tblRoles;
        $tblGroup = Utils::tblGroups;
        $tblCorp = Utils::tblCorp;
        $pre = Utils::prefix;
        $this->db->select("$tbl.id,$tbl.email,firstname,lastname,$tbl.phone,$tblRole.name AS role,$tblGroup.name AS group,CONCAT('$folder',profile_picture) AS profile_picture,
            CASE WHEN $pre$tbl.status='active' THEN 'active' ELSE 'inactive' END AS status,
            corp.name AS business_name,corp.email AS business_email,corp.phone AS business_phone,
            CONCAT('$folder_logo',corp.logo) AS logoUrl
        ");
        $this->db->join($tblRole,"$tblRole.id=$tbl.role",'left');
        $this->db->join($tblGroup,"$tblGroup.id=$tbl.group_id",'left');
        $this->db->join("$tblCorp corp","corp.id=$tbl.biz_id",'left');
        $this->db->where([$tbl.'.id'=>$this->ut->cid()]);
        return $this->db->get($tbl)->row();
    }
}
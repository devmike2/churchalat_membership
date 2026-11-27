<?php 
/** created by Timothy */
class Utils{
    const hash = "churchalat@";
    const key = "churchalat@";
    const servername = "https://mychurchalat.com";
    const ttl = 9000;
    const ttl_refresh = 604800;
    const siteName = "Churchalat";
    const tagName = "";
    const domain = "churchalat";
    const upload_path = 'uploads/';

    const main_url = "http://localhost/churchalat/";
    // const main_url = "https://api.churchalat.com/";

    const isTesting = true;
    const tblRq = 'approval_request';
    const tblCGM = 'connect_group_members';
    const tblCG = 'connect_group';
    const tblForm = 'custom_forms';
    const tblFields = 'custom_form_fields';
    const tblRes = 'custom__form_responses';
    const tblD = 'departments';
    const tblDM = 'departments_members';
    const tblAddress = 'members_Addresses';
    const tblContact = 'members_contacts';
    const tblNotes = 'members_notes';
    const tblTags = 'members_tags';
    const tblProfiles = 'members_profiles';
    const tblMembers = 'members';
    const tblCat = 'membership_categories';
    const tblVisitors = 'visitor_record';
    const prefix = 'ca_';

    const publicKey = '3DVl3TRHMobeNxa6v_LwdmrpXGGHhXSWbt8yNC-5xQTZw_aCvj8YUVL-G4xoszZ_a-sOZ6BXtWajZom8_7u84w';

    public function cid(){
        $userData = Utils::getCurrentUserRec();
        return $userData->id ?? NULL;
    }
    public function hasGroup(){
        if($this->isInternal()) return true;
        $userData = Utils::getCurrentUserRec();
        return $userData->group_id ?? NULL;
    }
    public function date($date=NULL,$noTime=NULL){
        if($date){
            $date = new DateTime($date);
            $date->setTimezone(new DateTimeZone('Africa/Lagos'));
            return $date->format('Y-m-d'); // Might output: 2025-05-12
        }
        else if($noTime) return date('Y-m-d');
        else return date('Y-m-d H:i:s');
    }
    public function dateTime($date=NULL){
        $date = date('Y-m-d H:i:s');
        return date('Y-m-d H:i:s',strtotime($date));
    }
    public function pDenied($msg=NULL){
        Utils::setResponse2(false,'Permission denied. '.$msg);
    }
    public static function getContents()
    {
        return json_decode(file_get_contents("php://input"), true);
    }
  
    public static function generateServiceToken($user_data)
    {
        $issuedAt = time();
        $notBefore = $issuedAt;             //configure the time token is active from issued time
        $expire = $notBefore + Utils::ttl;
        $key = base64_encode(Utils::key);
        $data = array(
            'iat' => $issuedAt,         // Issued at: time when the token was generated
            'jti' => $key,          // Json Token Id: an unique identifier for the token
            'iss' => Utils::servername,       // Issuer
            'nbf' => $notBefore,        // Timestamp of when the token should start being considered valid.
            'exp' => $expire,           // Expire
            'data' => $user_data,
            'type' => 'service'
        );
        return JWT::encode($data, $key, 'HS512');
    }
    public static function getToken()
    {
        $header = getallheaders();
        $header['Auth'] = $header['Auth'] ?? $header['Authorization'] ?? NULL;
        if(!isset($header["Auth"]) && isset($header["Auth"]))
            $header["Auth"] = $header["Auth"];
        if (isset($header["Auth"])) {
            return $token = sscanf($header["Auth"], "Bearer %s")[0];
        } else {
            return false;
        }
    }
    public static function setResponse($message, $statusCode)
    {
        $message = array('message'=>$message,'status'=>$statusCode);
        return json_encode($message);
    }
    public static function setResponse2($status, $message, $statusCode=NULL)
    {
        $ci =& get_instance();
        if(!$statusCode)
            $statusCode = 200;
        $message = array('message'=>$message,'status'=>$status);
        $ci->response($message,$statusCode);
    }
    public static function setResponse3($status, $message, $statusCode,$data)
    {
        $ci =& get_instance();
        $message = array('message'=>$message,'status'=>$status,'data'=>$data);
        $ci->response($message,$statusCode);
    }
    public static function getCurrentUserId()
    {
        $ci =& get_instance();
        $header = getallheaders();
        
        $header['Auth'] = $header['Auth'] ?? $header['Authorization'];

        if(!isset($header["Auth"]) && isset($header["Auth"])) $header["Auth"] = $header["Auth"];
        if (isset($header["Auth"])) {
            $token = sscanf($header["Auth"], "Bearer %s")[0];
            $encoded_key = base64_encode(Utils::key);
            $exist = $ci->GenModel->fetch_single(Utils::tblAT, ['token'=> $token]);
            if(!$exist){
                http_response_code(401);
                return false;
            }
            try {
                $decoded = JWT::decode($token, $encoded_key, array('HS512'));
                return $decoded->data->id;
            } catch (Exception $ex) {
                return http_response_code(401);
            }
        } else {
            return false;
        }
    }
    
    public static function getCurrentUserRec()
    {
        $header = getallheaders();
        $header['Auth'] = $header['Auth'] ?? $header['Authorization'];
        if(!isset($header["Auth"]) && isset($header["Auth"]))
            $header["Auth"] = $header["Auth"];
        if (isset($header["Auth"])) {
            $token = sscanf($header["Auth"], "Bearer %s")[0];
            $encoded_key = base64_encode(Utils::key);
            try {
                $decoded = JWT::decode($token, $encoded_key, array('HS512'));
                return $decoded->data;
            } 
            catch (Exception $ex){
                return http_response_code(401);
            }
        } 
        else return false;
    }
    public function urlForm($text)
	{
		return strtolower(preg_replace("/[\s_:.$@;,]/", "-", $text));
    }
    public function cors2(){
        try{
            $allowed_cors_origins = ['http://localhost','http://localhost:8101','http://localhost:8102', 'http://localhost:8103', 'http://localhost:8100','https://app.churchalat.com','https://localhost:8100','https://admin.churchalat.com'];
            if(!empty($_SERVER['HTTP_ORIGIN'])){
                header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
                if(in_array($_SERVER['HTTP_ORIGIN'],$allowed_cors_origins)){}
                else{
                    Utils::setResponse2(false,'Not allowed',403);
                }
            }
            header('Access-Control-Expose-Headers: Auth,auth,Authorization,authorization,Version,version');
            header('Access-Control-Allow-Credentials: true');
            header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
            header('Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, auth, Auth,Authorization,authorization,Version,version');
            if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') Utils::setResponse2(true,'Preflight',204);
        }
        catch(Exception $ex){
            self::logError($ex);
        }
    }
    public function doVet($type){
        $header = getallheaders();
        $ci =& get_instance();
        $header['Auth'] = $header['Auth'] ?? $header['Authorization'] ?? NULL;
        if(!isset($header["Auth"]) && isset($header["auth"]))
        $header["Auth"] = $header["auth"];
        if (isset($header["Auth"])) {
            $token = sscanf($header['Auth'], "Bearer %s")[0];
            $encoded_key = base64_encode(Utils::key);
            $val = JWT::decode($token, $encoded_key, array('HS512'));
            if($val->data->role=='1'){
                if($type=='student')
                return true;
            }
            return false;
        }
    }
    public function vetPublic()
    {
        $header = getallheaders();
        $ci =& get_instance();
        $apiKey = $header['X-API-KEY'] ?? null;
        if (!$apiKey || !hash_equals(Utils::publicKey, trim($apiKey))) {
            return $ci->response([
                'status'  => false,
                'message' => 'Unauthorized.'
            ], 401);
        }

        return true;
    }
    public function vet($message){
        $header = getallheaders();
        $ci =& get_instance();
        
        if(!empty($header['client-id'])) self::vetService();

        $header['Auth'] = $header['Auth'] ?? $header['Authorization'] ?? NULL;

        if (isset($header["Auth"])) {
            $token = sscanf($header["Auth"], "Bearer %s")[0];
            $encoded_key = base64_encode(Utils::key);
            try{
                $data = JWT::decode($token, $encoded_key, array('HS512'));
            }
            catch(Exception $ex){
                return $ci->response(['status'=>false,'message'=>$ex->getMessage()], 401);
            }
            try {
                Utils::checkIP();
                $data = JWT::decode($token, $encoded_key, array('HS512'));
                if(@$data->data->agent!==$ci->agent->agent){
                    if(@$header['movement']=='internal'){}
                    else return $ci->response(['status'=>false,'message'=>'Access denied. Agent Mismatch!'], 401);
                }
            }
            catch (Exception $ex) {
                return $ci->response(['status'=>false,'message'=>$ex->getMessage()], 401);
            }
        } else {
            return $ci->response(['status'=>false,'message'=>'An error occured'], 401);
        }
    }
    public function vetService($message = NULL,$enforceAuth = NULL){
        $message = $message ?? ['status'=> false,'message'=>'Not allowed'];
        $header = getallheaders();
        $ci =& get_instance();
       
        if(@$header['client-id']!=self::client_id()) return $ci->response(['status'=>false,'message'=>'Access denied'], 401);
    
        if(!$enforceAuth) return true;

        $header['Auth'] = $header['Auth'] ?? NULL;

        if (isset($header["Auth"])) {
            $token = sscanf($header["Auth"], "Bearer %s")[0];
            $encoded_key = base64_encode(Utils::key);
            try{
                $data = JWT::decode($token, $encoded_key, array('HS512'));
                if($data->type!='service') return $ci->response(['status'=>false,'message'=>'Authentication failed'], 401);
            }
            catch(Exception $ex){
                return $ci->response(['status'=>false,'message'=>$ex->getMessage()], 401);
            }
        } else {
            return $ci->response(['status'=>false,'message'=>'Authentication error occured'], 401);
        }
    }
    public function client_id(){
        return date('d').'-churchalat-'.date('y');
    }
    public static function isSystemAdmin($token=NULL)
    {
        if($token){
            $userData = Utils::getCurrentUserRecToken($token);
            //get role
            $ci =& get_instance();
            $role = $ci->GenModel->fetch_single(Utils::tblGroups,array('id'=>$userData->group_id));
            if($role->name=='owner' || $role->name=='super_admin'){
                return true;
            }
            else
                return false;
        }
        else{
            $userData = Utils::getCurrentUserRec();
            $ci =& get_instance();
            $role = $ci->GenModel->fetch_single(Utils::tblGroups,array('id'=>@$userData->group_id));
            if(@$role->name=='owner' || @$role->name=='super_admin'){
                return true;
            }
            else
                return false;
        }
    }
    function GP(){
        $ci =& get_instance();
        return $ci->db->get_where('permissions',array('group_id'=>Utils::getCurrentUserRec()->group_id))->row_array();
    }
    public function checkPermissions($action = null, $js = null, $module = null, $token = null)
    {
        if($this->isInternal()) return true;
        if(Utils::isTesting) return true;
        if (!Utils::actionPermissions($action, $module, $token)) {
            $status = false;
            $msg = 'Access denied. You do not have permission or right to perform action.';
            Utils::setResponse2($status,$msg,200);
        }
        else{
            return true;
        }
    }
    public function isInternal(){
        $header = getallheaders();
        if(empty($header['client-id']) || $header['client-id']!=self::client_id()) return false;
        self::vetService();
        return true;
    }
    public function actionPermissions($action = null, $module = null, $token = null)
    {
        if(Utils::isTesting) return true;
        $ci =& get_instance();
        if($token) $userData = Utils::getCurrentUserRecToken($token);
        else $userData = Utils::getCurrentUserRec();
        $role = $ci->GenModel->fetch_single(Utils::tblGroups,array('id'=>@$userData->group_id));
        if (Utils::isSystemAdmin($token)) {
            if (Utils::isSystemAdmin($token) && stripos($action, 'delete') !== false) {
                //return false
            }
            return true;
        }
        else {
            if (!$module) $module = Utils::classname()['m'];
            if (!$action) $action = @Utils::classname()['v'];
            $module = strtolower($module);
            if (@Utils::GP()[$module . '-' . $action] == 1) {
                return true;
            } else {
                return false;
            }
        }
    }
    function classname(){
        $ci =& get_instance();
        $m = $ci->router->fetch_class();
        $v = $ci->router->fetch_method();
        return ['m'=>$m,'v'=>$v];
    }   
    public function checkIP(){
        return true;
        // $ci =& get_instance();
        // $check = $ci->GenModel->fetch_single('ips',['ip'=>$ci->input->ip_address(),'allow'=>'0']);
        // if(isset($check)){
        //     Utils::setResponse2(false,'Access denied. Seems your credentials are suspicious. Kindly contact admin! ['.$check['id'].']',400);
        // }
    }
    public function trimData($data){
        foreach($data as $key=>$value){
            if(!is_numeric($value) && (empty($value) || $value=='null')) unset($data[$key]);
        }
        return $data;
    }
    public function trimDataNull($data){
        foreach($data as $key=>$value){
            if(!is_numeric($value) && empty($value) || $value=="null" || $value=="undefined" || $value=='1970-01-01') unset($data[$key]);
        }
        return $data;
    }
    public function logError($ex){
        self::setResponse2(false,'An error occured. '.$ex->getMessage(),500);
    }
    public function initLogin(){
        $ci =& get_instance();
        $loginData = [
            'ip'=>$ci->input->ip_address(),
            'user_id'=>self::getCurrentUserId(),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $ci->GenModel->create(Utils::tblLogins,$loginData);
    }    
    public function captcha(array $data){
        if(self::isTesting) return (Object)['success'=>true];
        $ci =& get_instance();
        $data['secret'] = '6LcaRhUqAAAAADqMyONWSlXfRxvUGCBaWoClqsdh';
        $curl = curl_init();
        $fields = http_build_query($data);
        curl_setopt_array($curl, array(
        CURLOPT_URL => "https://www.google.com/recaptcha/api/siteverify",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $fields,
        CURLOPT_HTTPHEADER => array(
            "Content-Type: application/x-www-form-urlencoded",
        ),
        ));
        $response2 = $response = curl_exec($curl);

        curl_close($curl);
        $response = json_decode($response);
        return $response;
    }
    public function curlGet($url, $params = [], $authToken = null, $headers = [])
    {
        $authTokenInit = $authToken;
        $authToken = $authToken ?? self::getToken();
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init($url);

        $defaultHeaders = ['Accept: application/json'];

        if ($authToken) {
            $defaultHeaders[] = "Auth: Bearer $authToken";
            $defaultHeaders[] = "movement: internal";
            if($authTokenInit) $defaultHeaders[] = "client-id: ".self::client_id();
        }

        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => array_merge($defaultHeaders, $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $body  = curl_exec($ch);
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        return [
            'status' => !$error,
            'code'   => $code,
            'error'  => $error ?: null,
            'body'   => $body,
            'json'   => json_decode($body, true)
        ];
    }
    public function curlPost($url, $data = null, $authToken = null, $headers = [])
    {
        $authTokenInit = $authToken;
        $authToken = $authToken ?? self::getToken();
        $ch = curl_init($url);

        $defaultHeaders = ['Accept: application/json'];

        if ($authToken) {
            $defaultHeaders[] = "Auth: Bearer $authToken";
            $defaultHeaders[] = "movement: internal";
            $defaultHeaders[] = "client-id: ".self::client_id();
        }
       if($authTokenInit || strpos($url,'login')) $defaultHeaders[] = "client-id: ".self::client_id();


        if (is_array($data)) {
            $data = json_encode($data);
            $defaultHeaders[] = 'Content-Type: application/json';
        }

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_HTTPHEADER     => $defaultHeaders,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $body  = curl_exec($ch);
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        return [
            'status' => !$error,
            'code'   => $code,
            'error'  => $error ?: null,
            'body'   => $body,
            'json' => json_decode($body, true),
            'json_error' => json_last_error_msg()
        ];
    }

    public function curlPut($url, $data = null, $authToken = null, $headers = [])
    {
        $authTokenInit = $authToken;
        $authToken = $authToken ?? self::getToken();
        $ch = curl_init($url);

        $defaultHeaders = ['Accept: application/json'];

        if ($authToken) {
            $defaultHeaders[] = "Auth: Bearer $authToken";
            $defaultHeaders[] = "movement: internal";
            $defaultHeaders[] = "client-id: ".self::client_id();
        }
        if($authTokenInit) $defaultHeaders[] = "client-id: ".self::client_id();

        if (is_array($data)) {
            $data = json_encode($data);
            $defaultHeaders[] = 'Content-Type: application/json';
        }

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => "PUT",
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_HTTPHEADER     => array_merge($defaultHeaders, $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $body  = curl_exec($ch);
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        return [
            'status' => !$error,
            'code'   => $code,
            'error'  => $error ?: null,
            'body'   => $body,
            'json'   => json_decode($body, true)
        ];
    }

    public function curlDelete($url, $data = null, $authToken = null, $headers = [])
    {
        $authTokenInit = $authToken;
        $authToken = $authToken ?? self::getToken();
        $ch = curl_init($url);

        $defaultHeaders = ['Accept: application/json'];

        if ($authToken) {
            $defaultHeaders[] = "Auth: Bearer $authToken";
            $defaultHeaders[] = "movement: internal";
        }

        if (is_array($data)) {
            $data = json_encode($data);
            $defaultHeaders[] = 'Content-Type: application/json';
        }
        if($authTokenInit) $defaultHeaders[] = "client-id: ".self::client_id();

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => "DELETE",
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_HTTPHEADER     => array_merge($defaultHeaders, $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $body  = curl_exec($ch);
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        return [
            'status' => !$error,
            'code'   => $code,
            'error'  => $error ?: null,
            'body'   => $body,
            'json'   => json_decode($body, true)
        ];
    }
    public function sha($value){
        return hash('sha256', $value);
    }
    public function serviceAuth(){
        $url = self::main_url.'auth/service_login/';
        $auth_service = self::curlPost($url, ['service'=>'ledger'],NULL,['client-id'=>self::client_id()]);
        $auth_service = $auth_service['body'] ?? NULL;
        if(!empty($auth_service)) $auth_service = json_decode($auth_service);
        return $auth_service->service_token ?? NULL;
    }
    public function generateId($prefix = 'org')
    {
        $ci =& get_instance();

        do {
            $hash = strtoupper(bin2hex(random_bytes(3))); // 6 hex characters
            $code = strtoupper($prefix . '-' . $hash);

            switch ($prefix) {
                case 'org':
                    $check = $ci->GenModel->fetch_single(
                        Utils::tblOrg,
                        ['org_uuid' => $code]
                    );
                    break;

                case 'bh':
                    $check = $ci->GenModel->fetch_single(
                        Utils::tblBH,
                        ['bh_uuid' => $code]
                    );
                    break;

                case 'adr':
                    $check = $ci->GenModel->fetch_single(
                        Utils::tblAdd,
                        ['address_uuid' => $code]
                    );
                    break;

                default:
                    $check = null;
                    break;
            }

        } while (!empty($check));

        return $code;
    }
    public function getUserDetails($user_id)
    {
        $ci =& get_instance(); 
        $url = Utils::main_url . "auth/user-details/$user_id";

        $response = $ci->ut->curlGet($url, [], Utils::getToken());
       
        if (empty($response['json']['status']) ||$response['json']['status'] != true) {
            return null;
        }

        $user = $response['json']['data'] ?? null;

        if (empty($user)) {
            return null;
        }
        
        return [
            'id' => $user['id'] ?? null,
            'name' => $user['profile']['user_name'] ?? null,
            'email' => $user['email'] ?? null,
        ];
    }
   

  
  
}
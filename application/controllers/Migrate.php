<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate extends CI_Controller {

    public function index()
    {
        
        $this->load->library('migration');

        if ($this->migration->latest() === FALSE) {
            echo $this->migration->error_string();
            exit(1);
        } else {
            echo "Migration successful\n";
        }
    }
}
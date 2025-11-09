<?php
class User {
    public $Id;
    public $Name;
    public $Password;
    public $Description;
    public $Tags;
    public $Path;
    public $Admin;

    public function __construct($_id=null,$_name=null,$_password=null,$_desc=null,$_tags=null,$_path=null,$_admin=null){
        $this->Id=$_id;
        $this->Name=$_name;
        $this->Password=$_password;
        $this->Description=$_desc;
        $this->Tags=$_tags;
        $this->Path=$_path;
        $this->Admin=$_admin;
    }
}
?>
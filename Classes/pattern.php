<?php
class Pattern {
    public $Id;
    public $Name;
    public $Author;
    public $UserId;
    public $Data;
    public $Description;

    public function __construct($_id=null,$_name=null,$_author=null,$_userid=null,$_data=null,$_description=null){
        $this->Id=$_id;
        $this->Name=$_name;
        $this->Author=$_author;
        $this->UserId=$_userid;
        $this->Data=$_data;
        $this->Description=$_description;
    }
}
?>
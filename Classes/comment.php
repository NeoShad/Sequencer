<?php
class Comment {
    public $Id;
    public $Author;
    public $UserId;
    public $PatternId;
    public $Content;

    public function __construct($_id=null,$_author=null,$_userId=null,$_patternId=null,$_content=null){
        $this->Id=$_id;
        $this->Author=$_author;
        $this->UserId=$_userId;
        $this->PatternId=$_patternId;
        $this->Content=$_content;
    }
}
?>
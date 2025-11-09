<?php
class Reaction {
    public $Id;
    public $UserId;
    public $PatternId;
    public $Type;

    public function __construct($_id=null,$_userId=null,$_patternId=null,$_type=null){
        $this->Id=$_id;
        $this->UserId=$_userId;
        $this->PatternId=$_patternId;
        $this->Type=$_type;
    }
}
?>
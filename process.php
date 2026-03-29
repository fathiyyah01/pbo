<?php
class FormData {
    public $firstname, $lastname, $phone, $address;
    function __construct($f, $l, $p, $a) {
        $this->firstname = $f;
        $this->lastname = $l;
        $this->phone = $p;
        $this->address = $a;
    }
    function display() {
        return "Hi, my name is $this->firstname $this->lastname<br>Phone: $this->phone<br>Address: $this->address";
    }
}
if ($_POST) {
    $data = new FormData($_POST['firstname'], $_POST['lastname'], $_POST['phone'], $_POST['address']);
    header('Location: result.php?output=' . urlencode($data->display()));
}
?>
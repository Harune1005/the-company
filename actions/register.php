<?php
require_once "../classes/User.php";//inport user class

//Create an object
$user = new User;

//Call the method
$user->store($_POST); //$_POST holds al the date from the form in views/register.php 
?>
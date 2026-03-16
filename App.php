<?php
require_once 'classes/Session.php';
require_once 'classes/Request.php';
require_once 'inc/connection.php';
require_once 'classes/validation/validator.php';
require_once 'classes/validation/Required.php';
require_once 'classes/validation/Str.php';
require_once 'classes/validation/Validation.php';
use Classes\Request;
use Classes\Session;

use Classes\Validation\Required;
use Classes\Validation\Str;
use Classes\Validation\Validation;
use Classes\Validation\Validator;
$request = new Request();
$session = new Session();
$validation=new Validation();
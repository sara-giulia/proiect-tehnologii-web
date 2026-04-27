<?php
session_start();
require_once __DIR__. "/controllers/testController.php";
require_once __DIR__. "/models/testModel.php";
require_once __DIR__. "/views/testView.php";

// rulezi direct controller-ul
new TestController("renderTemplate", []);
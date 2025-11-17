<?php
require_once 'config/SessionManager.php';

SessionManager::destroySession();
header('Location: login.php');
exit();


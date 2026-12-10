<?php
/**
 * bootstrap.php
 * Το bootstrap.php φορτώνεται στην αρχή κάθε σελίδας που χρειάζεται session:
 * φορτώνει τις κλάσεις (Database, Validator, Auth) και ξεκινά το session.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/Auth.php';

Auth::startSession();

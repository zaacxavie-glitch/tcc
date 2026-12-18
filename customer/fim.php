<?php
$upload_dir = 'assets/images/users/';

if (is_writable($upload_dir)) {
    echo 'Success: The directory is writable.';
} else {
    echo 'Error: The directory is NOT writable.';
}
?>
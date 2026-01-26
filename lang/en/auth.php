<?php
 
/*
|--------------------------------------------------------------------------
| Authentication Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used for authentication-related messages
| across both the dashboard and the website. The file dynamically loads
| the appropriate language file based on the current request path.
|
*/

return request()->is('*/dashboard/*')
    ? include __DIR__ .'/dashboard/auth.php'
    : include __DIR__ .'/web/auth.php';

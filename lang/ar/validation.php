<?php

/*
|--------------------------------------------------------------------------
| Validation Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used for validation error messages
| across both the dashboard and the website. The file dynamically loads
| the appropriate language file based on the current request path.
|
*/

return request()->is('*/dashboard/*')
    ? include __DIR__ .'/dashboard/validation.php'
    : include __DIR__ .'/web/validation.php';

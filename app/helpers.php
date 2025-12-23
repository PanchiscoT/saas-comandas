<?php

use App/Models/Tenant;

if (! function_exists('tenant')) {
    function tenant(): tenant
    {
        return app('tenant');
    }
}
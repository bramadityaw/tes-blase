<?php

namespace App;

enum UserRole : string
{
    use DatabaseEnum;
    case Admin = 'admin';
    case SuperAdmin = 'superadmin';
    case Employee = 'employee';
    case Supervisor = 'supervisor';
}

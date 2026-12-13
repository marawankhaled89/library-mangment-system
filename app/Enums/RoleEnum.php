<?php

namespace App\Enums;

enum RoleEnum:string
{
case SUPERADMIN = 'superadmin';
case ADMIN = 'admin';
case LIBRARIAN = 'librarian';
case MEMBER = 'member';


}

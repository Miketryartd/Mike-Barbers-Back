<?php

namespace App;

enum UserRole: string
{
    //
    case Admin = "admin";
    case Manager = "manager";
    case Staff = "staff";
    case Customer = "customer";
}

<?php

namespace App;

enum Status: string
{
    //
    case Confirmed = "confirmed";
    case Paid = "paid";
    case Pending = "pending";
    case Cancelled = "cancelled";
}

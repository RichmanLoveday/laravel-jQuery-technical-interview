<?php

namespace App;

enum TicketStatusEnum: string
{
    case OPEN = 'open';
    case RESOLVED = 'resolved';
}

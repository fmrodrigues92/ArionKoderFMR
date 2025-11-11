<?php
namespace ArionKoderFMR\Domain\Enums;

enum TaskStatus: string { 
    case Backlog='Backlog'; 
    case ToDo='To Do'; 
    case InProgress='In Progress'; 
    case Review='Review'; 
    case Done='Done'; 
    case Blocked='Blocked'; 
}

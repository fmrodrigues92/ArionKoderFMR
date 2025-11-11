<?php
namespace ArionKoderFMR\Domain\Enums;

enum TaskPriority: string { 
    case Low='Low'; 
    case Medium='Medium'; 
    case High='High'; 
    case Critical='Critical'; 
}

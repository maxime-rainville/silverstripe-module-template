<?php

namespace ArchiPro\ModuleTemplate;

use SilverStripe\ORM\DataObject;

class Hello extends DataObject
{
    private static $db = [
        'Name' => 'Varchar',
    ];
}
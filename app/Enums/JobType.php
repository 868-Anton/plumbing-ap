<?php

namespace App\Enums;

enum JobType: string
{
    case KitchenRepipe = 'kitchen_repipe';
    case LeakRepair = 'leak_repair';
    case FixtureInstall = 'fixture_install';
}

<?php

namespace App\Enums;

enum FinancialInsightSeverity: string
{
    case Info = 'info';
    case Warning = 'warning';
    case Critical = 'critical';
}

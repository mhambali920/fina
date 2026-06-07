<?php

namespace App\Enums;

enum AiExtractionSource: string
{
    case Receipt = 'receipt';
    case Text = 'text';
    case Imported = 'imported';
}

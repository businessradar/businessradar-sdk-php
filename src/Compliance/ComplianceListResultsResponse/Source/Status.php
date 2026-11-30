<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceListResultsResponse\Source;

enum Status: string
{
    case ACTIVE = 'ACTIVE';

    case INACTIVE = 'INACTIVE';

    case UNKNOWN = 'UNKNOWN';

    case EMPTY = '';
}

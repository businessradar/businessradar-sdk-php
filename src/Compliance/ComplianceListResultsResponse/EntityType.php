<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceListResultsResponse;

enum EntityType: string
{
    case INDIVIDUAL = 'INDIVIDUAL';

    case COMPANY = 'COMPANY';

    case VESSEL = 'VESSEL';

    case AIRCRAFT = 'AIRCRAFT';

    case OTHER = 'OTHER';

    case EMPTY = '';
}

<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceCreateParams\Entity\Identifier;

/**
 * * `IMO` - Imo
 * * `MMSI` - Mmsi
 * * `COMPANY_NUMBER` - Company Number
 * * `TAX_ID` - Tax Id.
 */
enum Scheme: string
{
    case IMO = 'IMO';

    case MMSI = 'MMSI';

    case COMPANY_NUMBER = 'COMPANY_NUMBER';

    case TAX_ID = 'TAX_ID';
}

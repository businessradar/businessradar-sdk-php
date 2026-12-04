<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceCreateParams\Entity;

use Businessradar\Compliance\ComplianceCreateParams\Entity\Identifier\Scheme;
use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * Compliance entity identifier serializer.
 *
 * @phpstan-type IdentifierShape = array{
 *   scheme: Scheme|value-of<Scheme>, value: string
 * }
 */
final class Identifier implements BaseModel
{
    /** @use SdkModel<IdentifierShape> */
    use SdkModel;

    /**
     * * `IMO` - Imo
     * * `MMSI` - Mmsi
     * * `COMPANY_NUMBER` - Company Number
     * * `TAX_ID` - Tax Id.
     *
     * @var value-of<Scheme> $scheme
     */
    #[Required(enum: Scheme::class)]
    public string $scheme;

    #[Required]
    public string $value;

    /**
     * `new Identifier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Identifier::with(scheme: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Identifier)->withScheme(...)->withValue(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Scheme|value-of<Scheme> $scheme
     */
    public static function with(Scheme|string $scheme, string $value): self
    {
        $self = new self;

        $self['scheme'] = $scheme;
        $self['value'] = $value;

        return $self;
    }

    /**
     * * `IMO` - Imo
     * * `MMSI` - Mmsi
     * * `COMPANY_NUMBER` - Company Number
     * * `TAX_ID` - Tax Id.
     *
     * @param Scheme|value-of<Scheme> $scheme
     */
    public function withScheme(Scheme|string $scheme): self
    {
        $self = clone $this;
        $self['scheme'] = $scheme;

        return $self;
    }

    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}

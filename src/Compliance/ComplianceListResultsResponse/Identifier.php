<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceListResultsResponse;

use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * @phpstan-type IdentifierShape = array{
 *   country: string|null, type: string|null, value: string
 * }
 */
final class Identifier implements BaseModel
{
    /** @use SdkModel<IdentifierShape> */
    use SdkModel;

    #[Required]
    public ?string $country;

    #[Required]
    public ?string $type;

    #[Required]
    public string $value;

    /**
     * `new Identifier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Identifier::with(country: ..., type: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Identifier)->withCountry(...)->withType(...)->withValue(...)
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
     */
    public static function with(
        ?string $country,
        ?string $type,
        string $value
    ): self {
        $self = new self;

        $self['country'] = $country;
        $self['type'] = $type;
        $self['value'] = $value;

        return $self;
    }

    public function withCountry(?string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    public function withType(?string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}

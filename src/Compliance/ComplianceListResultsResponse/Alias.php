<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceListResultsResponse;

use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * @phpstan-type AliasShape = array{name: string, type: string|null}
 */
final class Alias implements BaseModel
{
    /** @use SdkModel<AliasShape> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Required]
    public ?string $type;

    /**
     * `new Alias()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Alias::with(name: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Alias)->withName(...)->withType(...)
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
    public static function with(string $name, ?string $type): self
    {
        $self = new self;

        $self['name'] = $name;
        $self['type'] = $type;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withType(?string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}

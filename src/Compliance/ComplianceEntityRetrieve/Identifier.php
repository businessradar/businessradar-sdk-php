<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceEntityRetrieve;

use Businessradar\Compliance\ComplianceEntityRetrieve\Identifier\Scheme;
use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * Compliance entity identifier serializer.
 *
 * @phpstan-type IdentifierShape = array{
 *   createdAt: \DateTimeInterface,
 *   entity: string,
 *   externalID: string,
 *   scheme: Scheme|value-of<Scheme>,
 *   updatedAt: \DateTimeInterface,
 *   value: string,
 * }
 */
final class Identifier implements BaseModel
{
    /** @use SdkModel<IdentifierShape> */
    use SdkModel;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required]
    public string $entity;

    #[Required('external_id')]
    public string $externalID;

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

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    #[Required]
    public string $value;

    /**
     * `new Identifier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Identifier::with(
     *   createdAt: ...,
     *   entity: ...,
     *   externalID: ...,
     *   scheme: ...,
     *   updatedAt: ...,
     *   value: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Identifier)
     *   ->withCreatedAt(...)
     *   ->withEntity(...)
     *   ->withExternalID(...)
     *   ->withScheme(...)
     *   ->withUpdatedAt(...)
     *   ->withValue(...)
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
    public static function with(
        \DateTimeInterface $createdAt,
        string $entity,
        string $externalID,
        Scheme|string $scheme,
        \DateTimeInterface $updatedAt,
        string $value,
    ): self {
        $self = new self;

        $self['createdAt'] = $createdAt;
        $self['entity'] = $entity;
        $self['externalID'] = $externalID;
        $self['scheme'] = $scheme;
        $self['updatedAt'] = $updatedAt;
        $self['value'] = $value;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withEntity(string $entity): self
    {
        $self = clone $this;
        $self['entity'] = $entity;

        return $self;
    }

    public function withExternalID(string $externalID): self
    {
        $self = clone $this;
        $self['externalID'] = $externalID;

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

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}

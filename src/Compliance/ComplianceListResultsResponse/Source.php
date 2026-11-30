<?php

declare(strict_types=1);

namespace Businessradar\Compliance\ComplianceListResultsResponse;

use Businessradar\Compliance\ComplianceListResultsResponse\Source\JurisdictionCountry;
use Businessradar\Compliance\ComplianceListResultsResponse\Source\Status;
use Businessradar\Core\Attributes\Optional;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * Compliance entity result source.
 *
 * @phpstan-type SourceShape = array{
 *   attributes?: mixed,
 *   authority?: string|null,
 *   delistedAt?: string|null,
 *   description?: string|null,
 *   document?: string|null,
 *   domain?: string|null,
 *   jurisdictionCountry?: null|JurisdictionCountry|value-of<JurisdictionCountry>,
 *   providerListingID?: string|null,
 *   providerName?: string|null,
 *   publicationDate?: string|null,
 *   sourceURL?: string|null,
 *   status?: null|Status|value-of<Status>,
 *   title?: string|null,
 *   url?: string|null,
 * }
 */
final class Source implements BaseModel
{
    /** @use SdkModel<SourceShape> */
    use SdkModel;

    /**
     * Provider-specific listing facts.
     */
    #[Optional]
    public mixed $attributes;

    #[Optional(nullable: true)]
    public ?string $authority;

    #[Optional('delisted_at', nullable: true)]
    public ?string $delistedAt;

    #[Optional(nullable: true)]
    public ?string $description;

    #[Optional(nullable: true)]
    public ?string $document;

    #[Optional(nullable: true)]
    public ?string $domain;

    /** @var value-of<JurisdictionCountry>|null $jurisdictionCountry */
    #[Optional(
        'jurisdiction_country',
        enum: JurisdictionCountry::class,
        nullable: true
    )]
    public ?string $jurisdictionCountry;

    #[Optional('provider_listing_id', nullable: true)]
    public ?string $providerListingID;

    #[Optional('provider_name', nullable: true)]
    public ?string $providerName;

    #[Optional('publication_date', nullable: true)]
    public ?string $publicationDate;

    #[Optional('source_url', nullable: true)]
    public ?string $sourceURL;

    /** @var value-of<Status>|null $status */
    #[Optional(enum: Status::class, nullable: true)]
    public ?string $status;

    #[Optional(nullable: true)]
    public ?string $title;

    #[Optional(nullable: true)]
    public ?string $url;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param JurisdictionCountry|value-of<JurisdictionCountry>|null $jurisdictionCountry
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        mixed $attributes = null,
        ?string $authority = null,
        ?string $delistedAt = null,
        ?string $description = null,
        ?string $document = null,
        ?string $domain = null,
        JurisdictionCountry|string|null $jurisdictionCountry = null,
        ?string $providerListingID = null,
        ?string $providerName = null,
        ?string $publicationDate = null,
        ?string $sourceURL = null,
        Status|string|null $status = null,
        ?string $title = null,
        ?string $url = null,
    ): self {
        $self = new self;

        null !== $attributes && $self['attributes'] = $attributes;
        null !== $authority && $self['authority'] = $authority;
        null !== $delistedAt && $self['delistedAt'] = $delistedAt;
        null !== $description && $self['description'] = $description;
        null !== $document && $self['document'] = $document;
        null !== $domain && $self['domain'] = $domain;
        null !== $jurisdictionCountry && $self['jurisdictionCountry'] = $jurisdictionCountry;
        null !== $providerListingID && $self['providerListingID'] = $providerListingID;
        null !== $providerName && $self['providerName'] = $providerName;
        null !== $publicationDate && $self['publicationDate'] = $publicationDate;
        null !== $sourceURL && $self['sourceURL'] = $sourceURL;
        null !== $status && $self['status'] = $status;
        null !== $title && $self['title'] = $title;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * Provider-specific listing facts.
     */
    public function withAttributes(mixed $attributes): self
    {
        $self = clone $this;
        $self['attributes'] = $attributes;

        return $self;
    }

    public function withAuthority(?string $authority): self
    {
        $self = clone $this;
        $self['authority'] = $authority;

        return $self;
    }

    public function withDelistedAt(?string $delistedAt): self
    {
        $self = clone $this;
        $self['delistedAt'] = $delistedAt;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withDocument(?string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

        return $self;
    }

    public function withDomain(?string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * @param JurisdictionCountry|value-of<JurisdictionCountry>|null $jurisdictionCountry
     */
    public function withJurisdictionCountry(
        JurisdictionCountry|string|null $jurisdictionCountry
    ): self {
        $self = clone $this;
        $self['jurisdictionCountry'] = $jurisdictionCountry;

        return $self;
    }

    public function withProviderListingID(?string $providerListingID): self
    {
        $self = clone $this;
        $self['providerListingID'] = $providerListingID;

        return $self;
    }

    public function withProviderName(?string $providerName): self
    {
        $self = clone $this;
        $self['providerName'] = $providerName;

        return $self;
    }

    public function withPublicationDate(?string $publicationDate): self
    {
        $self = clone $this;
        $self['publicationDate'] = $publicationDate;

        return $self;
    }

    public function withSourceURL(?string $sourceURL): self
    {
        $self = clone $this;
        $self['sourceURL'] = $sourceURL;

        return $self;
    }

    /**
     * @param Status|value-of<Status>|null $status
     */
    public function withStatus(Status|string|null $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}

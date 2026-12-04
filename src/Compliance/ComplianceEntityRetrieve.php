<?php

declare(strict_types=1);

namespace Businessradar\Compliance;

use Businessradar\Compliance\ComplianceEntityRetrieve\Director;
use Businessradar\Compliance\ComplianceEntityRetrieve\EntityType;
use Businessradar\Compliance\ComplianceEntityRetrieve\Gender;
use Businessradar\Compliance\ComplianceEntityRetrieve\Identifier;
use Businessradar\Compliance\ComplianceEntityRetrieve\Status;
use Businessradar\Core\Attributes\Optional;
use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DirectorShape from \Businessradar\Compliance\ComplianceEntityRetrieve\Director
 * @phpstan-import-type IdentifierShape from \Businessradar\Compliance\ComplianceEntityRetrieve\Identifier
 * @phpstan-import-type UboShape from \Businessradar\Compliance\Ubo
 *
 * @phpstan-type ComplianceEntityRetrieveShape = array{
 *   adverseMediaMonitoringEnabled: bool,
 *   aliases: list<string>,
 *   director: null|Director|DirectorShape,
 *   entityRole: string,
 *   entityType: EntityType|value-of<EntityType>,
 *   externalID: string,
 *   identifiers: list<Identifier|IdentifierShape>,
 *   name: string,
 *   sanctionMonitoringEnabled: bool,
 *   ubo: null|Ubo|UboShape,
 *   addressLocality?: string|null,
 *   addressRegion?: string|null,
 *   country?: string|null,
 *   dateOfBirth?: string|null,
 *   firstName?: string|null,
 *   gender?: null|Gender|value-of<Gender>,
 *   lastName?: string|null,
 *   middleName?: string|null,
 *   placeOfBirth?: string|null,
 *   postalCode?: string|null,
 *   status?: null|Status|value-of<Status>,
 *   streetAddress?: string|null,
 * }
 */
final class ComplianceEntityRetrieve implements BaseModel
{
    /** @use SdkModel<ComplianceEntityRetrieveShape> */
    use SdkModel;

    #[Required('adverse_media_monitoring_enabled')]
    public bool $adverseMediaMonitoringEnabled;

    /** @var list<string> $aliases */
    #[Required(list: 'string')]
    public array $aliases;

    /**
     * Custom Serializer for the Director Model.
     */
    #[Required]
    public ?Director $director;

    #[Required('entity_role')]
    public string $entityRole;

    /**
     * * `individual` - Individual
     * * `company` - Company
     * * `vessel` - Vessel.
     *
     * @var value-of<EntityType> $entityType
     */
    #[Required('entity_type', enum: EntityType::class)]
    public string $entityType;

    #[Required('external_id')]
    public string $externalID;

    /** @var list<Identifier> $identifiers */
    #[Required(list: Identifier::class)]
    public array $identifiers;

    #[Required]
    public string $name;

    #[Required('sanction_monitoring_enabled')]
    public bool $sanctionMonitoringEnabled;

    #[Required]
    public ?Ubo $ubo;

    #[Optional('address_locality', nullable: true)]
    public ?string $addressLocality;

    #[Optional('address_region', nullable: true)]
    public ?string $addressRegion;

    #[Optional(nullable: true)]
    public ?string $country;

    #[Optional('date_of_birth', nullable: true)]
    public ?string $dateOfBirth;

    #[Optional('first_name', nullable: true)]
    public ?string $firstName;

    /** @var value-of<Gender>|null $gender */
    #[Optional(enum: Gender::class, nullable: true)]
    public ?string $gender;

    #[Optional('last_name', nullable: true)]
    public ?string $lastName;

    #[Optional('middle_name', nullable: true)]
    public ?string $middleName;

    #[Optional('place_of_birth', nullable: true)]
    public ?string $placeOfBirth;

    #[Optional('postal_code', nullable: true)]
    public ?string $postalCode;

    /**
     * * `on_hold` - On Hold
     * * `queued` - Queued
     * * `in_progress` - In Progress
     * * `completed` - Completed
     * * `skipped` - Skipped
     * * `failed` - Failed.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    #[Optional('street_address', nullable: true)]
    public ?string $streetAddress;

    /**
     * `new ComplianceEntityRetrieve()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComplianceEntityRetrieve::with(
     *   adverseMediaMonitoringEnabled: ...,
     *   aliases: ...,
     *   director: ...,
     *   entityRole: ...,
     *   entityType: ...,
     *   externalID: ...,
     *   identifiers: ...,
     *   name: ...,
     *   sanctionMonitoringEnabled: ...,
     *   ubo: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComplianceEntityRetrieve)
     *   ->withAdverseMediaMonitoringEnabled(...)
     *   ->withAliases(...)
     *   ->withDirector(...)
     *   ->withEntityRole(...)
     *   ->withEntityType(...)
     *   ->withExternalID(...)
     *   ->withIdentifiers(...)
     *   ->withName(...)
     *   ->withSanctionMonitoringEnabled(...)
     *   ->withUbo(...)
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
     * @param list<string> $aliases
     * @param Director|DirectorShape|null $director
     * @param EntityType|value-of<EntityType> $entityType
     * @param list<Identifier|IdentifierShape> $identifiers
     * @param Ubo|UboShape|null $ubo
     * @param Gender|value-of<Gender>|null $gender
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        bool $adverseMediaMonitoringEnabled,
        array $aliases,
        Director|array|null $director,
        string $entityRole,
        EntityType|string $entityType,
        string $externalID,
        array $identifiers,
        string $name,
        bool $sanctionMonitoringEnabled,
        Ubo|array|null $ubo,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?string $country = null,
        ?string $dateOfBirth = null,
        ?string $firstName = null,
        Gender|string|null $gender = null,
        ?string $lastName = null,
        ?string $middleName = null,
        ?string $placeOfBirth = null,
        ?string $postalCode = null,
        Status|string|null $status = null,
        ?string $streetAddress = null,
    ): self {
        $self = new self;

        $self['adverseMediaMonitoringEnabled'] = $adverseMediaMonitoringEnabled;
        $self['aliases'] = $aliases;
        $self['director'] = $director;
        $self['entityRole'] = $entityRole;
        $self['entityType'] = $entityType;
        $self['externalID'] = $externalID;
        $self['identifiers'] = $identifiers;
        $self['name'] = $name;
        $self['sanctionMonitoringEnabled'] = $sanctionMonitoringEnabled;
        $self['ubo'] = $ubo;

        null !== $addressLocality && $self['addressLocality'] = $addressLocality;
        null !== $addressRegion && $self['addressRegion'] = $addressRegion;
        null !== $country && $self['country'] = $country;
        null !== $dateOfBirth && $self['dateOfBirth'] = $dateOfBirth;
        null !== $firstName && $self['firstName'] = $firstName;
        null !== $gender && $self['gender'] = $gender;
        null !== $lastName && $self['lastName'] = $lastName;
        null !== $middleName && $self['middleName'] = $middleName;
        null !== $placeOfBirth && $self['placeOfBirth'] = $placeOfBirth;
        null !== $postalCode && $self['postalCode'] = $postalCode;
        null !== $status && $self['status'] = $status;
        null !== $streetAddress && $self['streetAddress'] = $streetAddress;

        return $self;
    }

    public function withAdverseMediaMonitoringEnabled(
        bool $adverseMediaMonitoringEnabled
    ): self {
        $self = clone $this;
        $self['adverseMediaMonitoringEnabled'] = $adverseMediaMonitoringEnabled;

        return $self;
    }

    /**
     * @param list<string> $aliases
     */
    public function withAliases(array $aliases): self
    {
        $self = clone $this;
        $self['aliases'] = $aliases;

        return $self;
    }

    /**
     * Custom Serializer for the Director Model.
     *
     * @param Director|DirectorShape|null $director
     */
    public function withDirector(Director|array|null $director): self
    {
        $self = clone $this;
        $self['director'] = $director;

        return $self;
    }

    public function withEntityRole(string $entityRole): self
    {
        $self = clone $this;
        $self['entityRole'] = $entityRole;

        return $self;
    }

    /**
     * * `individual` - Individual
     * * `company` - Company
     * * `vessel` - Vessel.
     *
     * @param EntityType|value-of<EntityType> $entityType
     */
    public function withEntityType(EntityType|string $entityType): self
    {
        $self = clone $this;
        $self['entityType'] = $entityType;

        return $self;
    }

    public function withExternalID(string $externalID): self
    {
        $self = clone $this;
        $self['externalID'] = $externalID;

        return $self;
    }

    /**
     * @param list<Identifier|IdentifierShape> $identifiers
     */
    public function withIdentifiers(array $identifiers): self
    {
        $self = clone $this;
        $self['identifiers'] = $identifiers;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withSanctionMonitoringEnabled(
        bool $sanctionMonitoringEnabled
    ): self {
        $self = clone $this;
        $self['sanctionMonitoringEnabled'] = $sanctionMonitoringEnabled;

        return $self;
    }

    /**
     * @param Ubo|UboShape|null $ubo
     */
    public function withUbo(Ubo|array|null $ubo): self
    {
        $self = clone $this;
        $self['ubo'] = $ubo;

        return $self;
    }

    public function withAddressLocality(?string $addressLocality): self
    {
        $self = clone $this;
        $self['addressLocality'] = $addressLocality;

        return $self;
    }

    public function withAddressRegion(?string $addressRegion): self
    {
        $self = clone $this;
        $self['addressRegion'] = $addressRegion;

        return $self;
    }

    public function withCountry(?string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    public function withDateOfBirth(?string $dateOfBirth): self
    {
        $self = clone $this;
        $self['dateOfBirth'] = $dateOfBirth;

        return $self;
    }

    public function withFirstName(?string $firstName): self
    {
        $self = clone $this;
        $self['firstName'] = $firstName;

        return $self;
    }

    /**
     * @param Gender|value-of<Gender>|null $gender
     */
    public function withGender(Gender|string|null $gender): self
    {
        $self = clone $this;
        $self['gender'] = $gender;

        return $self;
    }

    public function withLastName(?string $lastName): self
    {
        $self = clone $this;
        $self['lastName'] = $lastName;

        return $self;
    }

    public function withMiddleName(?string $middleName): self
    {
        $self = clone $this;
        $self['middleName'] = $middleName;

        return $self;
    }

    public function withPlaceOfBirth(?string $placeOfBirth): self
    {
        $self = clone $this;
        $self['placeOfBirth'] = $placeOfBirth;

        return $self;
    }

    public function withPostalCode(?string $postalCode): self
    {
        $self = clone $this;
        $self['postalCode'] = $postalCode;

        return $self;
    }

    /**
     * * `on_hold` - On Hold
     * * `queued` - Queued
     * * `in_progress` - In Progress
     * * `completed` - Completed
     * * `skipped` - Skipped
     * * `failed` - Failed.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withStreetAddress(?string $streetAddress): self
    {
        $self = clone $this;
        $self['streetAddress'] = $streetAddress;

        return $self;
    }
}

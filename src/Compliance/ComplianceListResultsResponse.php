<?php

declare(strict_types=1);

namespace Businessradar\Compliance;

use Businessradar\Compliance\ComplianceListResultsResponse\Address;
use Businessradar\Compliance\ComplianceListResultsResponse\Alias;
use Businessradar\Compliance\ComplianceListResultsResponse\Country;
use Businessradar\Compliance\ComplianceListResultsResponse\EntityType;
use Businessradar\Compliance\ComplianceListResultsResponse\Identifier;
use Businessradar\Compliance\ComplianceListResultsResponse\Language;
use Businessradar\Compliance\ComplianceListResultsResponse\PepRelationship;
use Businessradar\Compliance\ComplianceListResultsResponse\PepTier;
use Businessradar\Compliance\ComplianceListResultsResponse\ResultType;
use Businessradar\Compliance\ComplianceListResultsResponse\SoeRelationshipType;
use Businessradar\Compliance\ComplianceListResultsResponse\Source;
use Businessradar\Compliance\ComplianceListResultsResponse\SourceType;
use Businessradar\Compliance\ComplianceListResultsResponse\Tag;
use Businessradar\Core\Attributes\Optional;
use Businessradar\Core\Attributes\Required;
use Businessradar\Core\Concerns\SdkModel;
use Businessradar\Core\Contracts\BaseModel;

/**
 * Compliance entity result.
 *
 * @phpstan-import-type AddressShape from \Businessradar\Compliance\ComplianceListResultsResponse\Address
 * @phpstan-import-type AliasShape from \Businessradar\Compliance\ComplianceListResultsResponse\Alias
 * @phpstan-import-type ComplianceEntityRetrieveShape from \Businessradar\Compliance\ComplianceEntityRetrieve
 * @phpstan-import-type IdentifierShape from \Businessradar\Compliance\ComplianceListResultsResponse\Identifier
 * @phpstan-import-type SourceShape from \Businessradar\Compliance\ComplianceListResultsResponse\Source
 * @phpstan-import-type TagShape from \Businessradar\Compliance\ComplianceListResultsResponse\Tag
 *
 * @phpstan-type ComplianceListResultsResponseShape = array{
 *   addresses: list<Address|AddressShape>,
 *   aliases: list<Alias|AliasShape>|null,
 *   automatedFalsePositiveRating: string|null,
 *   automatedFalsePositiveRatingComments: string|null,
 *   clusterID: string|null,
 *   createdAt: \DateTimeInterface,
 *   displayTitle: string,
 *   entity: ComplianceEntityRetrieve|ComplianceEntityRetrieveShape,
 *   externalID: string,
 *   identifiers: list<Identifier|IdentifierShape>|null,
 *   isClusterHead: bool,
 *   matchedKeyword: string|null,
 *   name: string,
 *   pepRoles: list<string>|null,
 *   resultType: ResultType|value-of<ResultType>,
 *   sources: list<Source|SourceShape>,
 *   structured: mixed,
 *   tags: list<Tag|TagShape>,
 *   birthDate?: string|null,
 *   birthPlace?: string|null,
 *   confidence?: float|null,
 *   country?: null|Country|value-of<Country>,
 *   entityType?: null|EntityType|value-of<EntityType>,
 *   formattedText?: string|null,
 *   formattedTextEn?: string|null,
 *   formattedTitle?: string|null,
 *   formattedTitleEn?: string|null,
 *   image?: string|null,
 *   language?: null|Language|value-of<Language>,
 *   nationality?: string|null,
 *   pepRelatedTo?: string|null,
 *   pepRelationship?: null|PepRelationship|value-of<PepRelationship>,
 *   pepTier?: null|PepTier|value-of<PepTier>,
 *   soeLegalForm?: string|null,
 *   soeOwnershipPercentage?: float|null,
 *   soeParentEntity?: string|null,
 *   soeRelationshipType?: null|SoeRelationshipType|value-of<SoeRelationshipType>,
 *   sourceDate?: \DateTimeInterface|null,
 *   sourceName?: string|null,
 *   sourceType?: null|SourceType|value-of<SourceType>,
 *   text?: string|null,
 *   textEn?: string|null,
 *   title?: string|null,
 *   titleEn?: string|null,
 *   url?: string|null,
 * }
 */
final class ComplianceListResultsResponse implements BaseModel
{
    /** @use SdkModel<ComplianceListResultsResponseShape> */
    use SdkModel;

    /** @var list<Address> $addresses */
    #[Required(list: Address::class)]
    public array $addresses;

    /** @var list<Alias>|null $aliases */
    #[Required(list: Alias::class)]
    public ?array $aliases;

    #[Required('automated_false_positive_rating')]
    public ?string $automatedFalsePositiveRating;

    #[Required('automated_false_positive_rating_comments')]
    public ?string $automatedFalsePositiveRatingComments;

    /**
     * Opaque group key from the Compliance API: results sharing the same cluster_id form one best-effort semantic similarity group within the same screened subject. Not an identifier of any other result (not an external_id). Null when ungrouped or not adverse media.
     */
    #[Required('cluster_id')]
    public ?string $clusterID;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Listed name for registry hits, headline for news results.
     */
    #[Required('display_title')]
    public string $displayTitle;

    #[Required]
    public ComplianceEntityRetrieve $entity;

    #[Required('external_id')]
    public string $externalID;

    /** @var list<Identifier>|null $identifiers */
    #[Required(list: Identifier::class)]
    public ?array $identifiers;

    /**
     * True for the one representative result per similarity group, plus all ungrouped results. `true` gives a condensed, deduplicated reading view, not a complete screening set — use the unfiltered list for screening.
     */
    #[Required('is_cluster_head')]
    public bool $isClusterHead;

    /**
     * Adverse media keyword this hit was found on (lowercase): the first keyword the compliance API highlighted in the title, else the snippet. Null for non-adverse-media results and for hits without a highlighted keyword (e.g. enforcement and ICIJ sources).
     */
    #[Required('matched_keyword')]
    public ?string $matchedKeyword;

    #[Required]
    public string $name;

    /** @var list<string>|null $pepRoles */
    #[Required('pep_roles', list: 'string')]
    public ?array $pepRoles;

    /**
     * * `sanction` - Sanction
     * * `pep` - Politically Exposed Person
     * * `adverse_media` - Adverse media
     * * `enforcement` - Enforcement
     * * `govt_owned` - Government owned.
     *
     * @var value-of<ResultType> $resultType
     */
    #[Required('result_type', enum: ResultType::class)]
    public string $resultType;

    /** @var list<Source> $sources */
    #[Required(list: Source::class)]
    public array $sources;

    /**
     * Deprecated, always null: use the typed result fields and sources[].attributes.
     */
    #[Required]
    public mixed $structured;

    /** @var list<Tag> $tags */
    #[Required(list: Tag::class)]
    public array $tags;

    #[Optional('birth_date', nullable: true)]
    public ?string $birthDate;

    #[Optional('birth_place', nullable: true)]
    public ?string $birthPlace;

    #[Optional(nullable: true)]
    public ?float $confidence;

    /** @var value-of<Country>|null $country */
    #[Optional(enum: Country::class, nullable: true)]
    public ?string $country;

    /** @var value-of<EntityType>|null $entityType */
    #[Optional('entity_type', enum: EntityType::class, nullable: true)]
    public ?string $entityType;

    #[Optional('formatted_text', nullable: true)]
    public ?string $formattedText;

    #[Optional('formatted_text_en', nullable: true)]
    public ?string $formattedTextEn;

    #[Optional('formatted_title', nullable: true)]
    public ?string $formattedTitle;

    #[Optional('formatted_title_en', nullable: true)]
    public ?string $formattedTitleEn;

    #[Optional(nullable: true)]
    public ?string $image;

    /** @var value-of<Language>|null $language */
    #[Optional(enum: Language::class, nullable: true)]
    public ?string $language;

    #[Optional(nullable: true)]
    public ?string $nationality;

    /**
     * Name of the PEP this person is related to (family / associate only).
     */
    #[Optional('pep_related_to', nullable: true)]
    public ?string $pepRelatedTo;

    /**
     * How this person relates to the PEP status: self, family or associate.
     *
     * * `SELF` - Self
     * * `FAMILY` - Family member
     * * `ASSOCIATE` - Close associate
     *
     * @var value-of<PepRelationship>|null $pepRelationship
     */
    #[Optional('pep_relationship', enum: PepRelationship::class, nullable: true)]
    public ?string $pepRelationship;

    /**
     * PEP tier of this match (national / regional / local / international).
     *
     * * `TIER_1` - Tier 1 (national)
     * * `TIER_2` - Tier 2 (regional)
     * * `TIER_3` - Tier 3 (local / SOE)
     * * `INTERNATIONAL_ORG` - International organization
     *
     * @var value-of<PepTier>|null $pepTier
     */
    #[Optional('pep_tier', enum: PepTier::class, nullable: true)]
    public ?string $pepTier;

    #[Optional('soe_legal_form', nullable: true)]
    public ?string $soeLegalForm;

    /**
     * Percentage of government ownership, when reported.
     */
    #[Optional('soe_ownership_percentage', nullable: true)]
    public ?float $soeOwnershipPercentage;

    /**
     * Immediate parent or controlling government entity.
     */
    #[Optional('soe_parent_entity', nullable: true)]
    public ?string $soeParentEntity;

    /**
     * Nature of this match's government relationship (ownership level or control without ownership).
     *
     * * `WHOLLY_OWNED` - Wholly state-owned
     * * `MAJORITY_OWNED` - Majority state-owned
     * * `MINORITY_OWNED` - Minority state-owned
     * * `STATE_CONTROLLED` - State-controlled
     * * `GOVERNMENT_LINKED` - Government-linked
     *
     * @var value-of<SoeRelationshipType>|null $soeRelationshipType
     */
    #[Optional(
        'soe_relationship_type',
        enum: SoeRelationshipType::class,
        nullable: true
    )]
    public ?string $soeRelationshipType;

    #[Optional('source_date', nullable: true)]
    public ?\DateTimeInterface $sourceDate;

    #[Optional('source_name', nullable: true)]
    public ?string $sourceName;

    /**
     * * `news` - News
     * * `icij` - ICIJ
     * * `enforcement` - Enforcement.
     *
     * @var value-of<SourceType>|null $sourceType
     */
    #[Optional('source_type', enum: SourceType::class)]
    public ?string $sourceType;

    #[Optional(nullable: true)]
    public ?string $text;

    #[Optional('text_en', nullable: true)]
    public ?string $textEn;

    #[Optional(nullable: true)]
    public ?string $title;

    #[Optional('title_en', nullable: true)]
    public ?string $titleEn;

    #[Optional(nullable: true)]
    public ?string $url;

    /**
     * `new ComplianceListResultsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ComplianceListResultsResponse::with(
     *   addresses: ...,
     *   aliases: ...,
     *   automatedFalsePositiveRating: ...,
     *   automatedFalsePositiveRatingComments: ...,
     *   clusterID: ...,
     *   createdAt: ...,
     *   displayTitle: ...,
     *   entity: ...,
     *   externalID: ...,
     *   identifiers: ...,
     *   isClusterHead: ...,
     *   matchedKeyword: ...,
     *   name: ...,
     *   pepRoles: ...,
     *   resultType: ...,
     *   sources: ...,
     *   structured: ...,
     *   tags: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ComplianceListResultsResponse)
     *   ->withAddresses(...)
     *   ->withAliases(...)
     *   ->withAutomatedFalsePositiveRating(...)
     *   ->withAutomatedFalsePositiveRatingComments(...)
     *   ->withClusterID(...)
     *   ->withCreatedAt(...)
     *   ->withDisplayTitle(...)
     *   ->withEntity(...)
     *   ->withExternalID(...)
     *   ->withIdentifiers(...)
     *   ->withIsClusterHead(...)
     *   ->withMatchedKeyword(...)
     *   ->withName(...)
     *   ->withPepRoles(...)
     *   ->withResultType(...)
     *   ->withSources(...)
     *   ->withStructured(...)
     *   ->withTags(...)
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
     * @param list<Address|AddressShape> $addresses
     * @param list<Alias|AliasShape>|null $aliases
     * @param ComplianceEntityRetrieve|ComplianceEntityRetrieveShape $entity
     * @param list<Identifier|IdentifierShape>|null $identifiers
     * @param list<string>|null $pepRoles
     * @param ResultType|value-of<ResultType> $resultType
     * @param list<Source|SourceShape> $sources
     * @param list<Tag|TagShape> $tags
     * @param Country|value-of<Country>|null $country
     * @param EntityType|value-of<EntityType>|null $entityType
     * @param Language|value-of<Language>|null $language
     * @param PepRelationship|value-of<PepRelationship>|null $pepRelationship
     * @param PepTier|value-of<PepTier>|null $pepTier
     * @param SoeRelationshipType|value-of<SoeRelationshipType>|null $soeRelationshipType
     * @param SourceType|value-of<SourceType>|null $sourceType
     */
    public static function with(
        array $addresses,
        ?array $aliases,
        ?string $automatedFalsePositiveRating,
        ?string $automatedFalsePositiveRatingComments,
        ?string $clusterID,
        \DateTimeInterface $createdAt,
        string $displayTitle,
        ComplianceEntityRetrieve|array $entity,
        string $externalID,
        ?array $identifiers,
        bool $isClusterHead,
        ?string $matchedKeyword,
        string $name,
        ?array $pepRoles,
        ResultType|string $resultType,
        array $sources,
        mixed $structured,
        array $tags,
        ?string $birthDate = null,
        ?string $birthPlace = null,
        ?float $confidence = null,
        Country|string|null $country = null,
        EntityType|string|null $entityType = null,
        ?string $formattedText = null,
        ?string $formattedTextEn = null,
        ?string $formattedTitle = null,
        ?string $formattedTitleEn = null,
        ?string $image = null,
        Language|string|null $language = null,
        ?string $nationality = null,
        ?string $pepRelatedTo = null,
        PepRelationship|string|null $pepRelationship = null,
        PepTier|string|null $pepTier = null,
        ?string $soeLegalForm = null,
        ?float $soeOwnershipPercentage = null,
        ?string $soeParentEntity = null,
        SoeRelationshipType|string|null $soeRelationshipType = null,
        ?\DateTimeInterface $sourceDate = null,
        ?string $sourceName = null,
        SourceType|string|null $sourceType = null,
        ?string $text = null,
        ?string $textEn = null,
        ?string $title = null,
        ?string $titleEn = null,
        ?string $url = null,
    ): self {
        $self = new self;

        $self['addresses'] = $addresses;
        $self['aliases'] = $aliases;
        $self['automatedFalsePositiveRating'] = $automatedFalsePositiveRating;
        $self['automatedFalsePositiveRatingComments'] = $automatedFalsePositiveRatingComments;
        $self['clusterID'] = $clusterID;
        $self['createdAt'] = $createdAt;
        $self['displayTitle'] = $displayTitle;
        $self['entity'] = $entity;
        $self['externalID'] = $externalID;
        $self['identifiers'] = $identifiers;
        $self['isClusterHead'] = $isClusterHead;
        $self['matchedKeyword'] = $matchedKeyword;
        $self['name'] = $name;
        $self['pepRoles'] = $pepRoles;
        $self['resultType'] = $resultType;
        $self['sources'] = $sources;
        $self['structured'] = $structured;
        $self['tags'] = $tags;

        null !== $birthDate && $self['birthDate'] = $birthDate;
        null !== $birthPlace && $self['birthPlace'] = $birthPlace;
        null !== $confidence && $self['confidence'] = $confidence;
        null !== $country && $self['country'] = $country;
        null !== $entityType && $self['entityType'] = $entityType;
        null !== $formattedText && $self['formattedText'] = $formattedText;
        null !== $formattedTextEn && $self['formattedTextEn'] = $formattedTextEn;
        null !== $formattedTitle && $self['formattedTitle'] = $formattedTitle;
        null !== $formattedTitleEn && $self['formattedTitleEn'] = $formattedTitleEn;
        null !== $image && $self['image'] = $image;
        null !== $language && $self['language'] = $language;
        null !== $nationality && $self['nationality'] = $nationality;
        null !== $pepRelatedTo && $self['pepRelatedTo'] = $pepRelatedTo;
        null !== $pepRelationship && $self['pepRelationship'] = $pepRelationship;
        null !== $pepTier && $self['pepTier'] = $pepTier;
        null !== $soeLegalForm && $self['soeLegalForm'] = $soeLegalForm;
        null !== $soeOwnershipPercentage && $self['soeOwnershipPercentage'] = $soeOwnershipPercentage;
        null !== $soeParentEntity && $self['soeParentEntity'] = $soeParentEntity;
        null !== $soeRelationshipType && $self['soeRelationshipType'] = $soeRelationshipType;
        null !== $sourceDate && $self['sourceDate'] = $sourceDate;
        null !== $sourceName && $self['sourceName'] = $sourceName;
        null !== $sourceType && $self['sourceType'] = $sourceType;
        null !== $text && $self['text'] = $text;
        null !== $textEn && $self['textEn'] = $textEn;
        null !== $title && $self['title'] = $title;
        null !== $titleEn && $self['titleEn'] = $titleEn;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * @param list<Address|AddressShape> $addresses
     */
    public function withAddresses(array $addresses): self
    {
        $self = clone $this;
        $self['addresses'] = $addresses;

        return $self;
    }

    /**
     * @param list<Alias|AliasShape>|null $aliases
     */
    public function withAliases(?array $aliases): self
    {
        $self = clone $this;
        $self['aliases'] = $aliases;

        return $self;
    }

    public function withAutomatedFalsePositiveRating(
        ?string $automatedFalsePositiveRating
    ): self {
        $self = clone $this;
        $self['automatedFalsePositiveRating'] = $automatedFalsePositiveRating;

        return $self;
    }

    public function withAutomatedFalsePositiveRatingComments(
        ?string $automatedFalsePositiveRatingComments
    ): self {
        $self = clone $this;
        $self['automatedFalsePositiveRatingComments'] = $automatedFalsePositiveRatingComments;

        return $self;
    }

    /**
     * Opaque group key from the Compliance API: results sharing the same cluster_id form one best-effort semantic similarity group within the same screened subject. Not an identifier of any other result (not an external_id). Null when ungrouped or not adverse media.
     */
    public function withClusterID(?string $clusterID): self
    {
        $self = clone $this;
        $self['clusterID'] = $clusterID;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Listed name for registry hits, headline for news results.
     */
    public function withDisplayTitle(string $displayTitle): self
    {
        $self = clone $this;
        $self['displayTitle'] = $displayTitle;

        return $self;
    }

    /**
     * @param ComplianceEntityRetrieve|ComplianceEntityRetrieveShape $entity
     */
    public function withEntity(ComplianceEntityRetrieve|array $entity): self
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
     * @param list<Identifier|IdentifierShape>|null $identifiers
     */
    public function withIdentifiers(?array $identifiers): self
    {
        $self = clone $this;
        $self['identifiers'] = $identifiers;

        return $self;
    }

    /**
     * True for the one representative result per similarity group, plus all ungrouped results. `true` gives a condensed, deduplicated reading view, not a complete screening set — use the unfiltered list for screening.
     */
    public function withIsClusterHead(bool $isClusterHead): self
    {
        $self = clone $this;
        $self['isClusterHead'] = $isClusterHead;

        return $self;
    }

    /**
     * Adverse media keyword this hit was found on (lowercase): the first keyword the compliance API highlighted in the title, else the snippet. Null for non-adverse-media results and for hits without a highlighted keyword (e.g. enforcement and ICIJ sources).
     */
    public function withMatchedKeyword(?string $matchedKeyword): self
    {
        $self = clone $this;
        $self['matchedKeyword'] = $matchedKeyword;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param list<string>|null $pepRoles
     */
    public function withPepRoles(?array $pepRoles): self
    {
        $self = clone $this;
        $self['pepRoles'] = $pepRoles;

        return $self;
    }

    /**
     * * `sanction` - Sanction
     * * `pep` - Politically Exposed Person
     * * `adverse_media` - Adverse media
     * * `enforcement` - Enforcement
     * * `govt_owned` - Government owned.
     *
     * @param ResultType|value-of<ResultType> $resultType
     */
    public function withResultType(ResultType|string $resultType): self
    {
        $self = clone $this;
        $self['resultType'] = $resultType;

        return $self;
    }

    /**
     * @param list<Source|SourceShape> $sources
     */
    public function withSources(array $sources): self
    {
        $self = clone $this;
        $self['sources'] = $sources;

        return $self;
    }

    /**
     * Deprecated, always null: use the typed result fields and sources[].attributes.
     */
    public function withStructured(mixed $structured): self
    {
        $self = clone $this;
        $self['structured'] = $structured;

        return $self;
    }

    /**
     * @param list<Tag|TagShape> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    public function withBirthDate(?string $birthDate): self
    {
        $self = clone $this;
        $self['birthDate'] = $birthDate;

        return $self;
    }

    public function withBirthPlace(?string $birthPlace): self
    {
        $self = clone $this;
        $self['birthPlace'] = $birthPlace;

        return $self;
    }

    public function withConfidence(?float $confidence): self
    {
        $self = clone $this;
        $self['confidence'] = $confidence;

        return $self;
    }

    /**
     * @param Country|value-of<Country>|null $country
     */
    public function withCountry(Country|string|null $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * @param EntityType|value-of<EntityType>|null $entityType
     */
    public function withEntityType(EntityType|string|null $entityType): self
    {
        $self = clone $this;
        $self['entityType'] = $entityType;

        return $self;
    }

    public function withFormattedText(?string $formattedText): self
    {
        $self = clone $this;
        $self['formattedText'] = $formattedText;

        return $self;
    }

    public function withFormattedTextEn(?string $formattedTextEn): self
    {
        $self = clone $this;
        $self['formattedTextEn'] = $formattedTextEn;

        return $self;
    }

    public function withFormattedTitle(?string $formattedTitle): self
    {
        $self = clone $this;
        $self['formattedTitle'] = $formattedTitle;

        return $self;
    }

    public function withFormattedTitleEn(?string $formattedTitleEn): self
    {
        $self = clone $this;
        $self['formattedTitleEn'] = $formattedTitleEn;

        return $self;
    }

    public function withImage(?string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * @param Language|value-of<Language>|null $language
     */
    public function withLanguage(Language|string|null $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    public function withNationality(?string $nationality): self
    {
        $self = clone $this;
        $self['nationality'] = $nationality;

        return $self;
    }

    /**
     * Name of the PEP this person is related to (family / associate only).
     */
    public function withPepRelatedTo(?string $pepRelatedTo): self
    {
        $self = clone $this;
        $self['pepRelatedTo'] = $pepRelatedTo;

        return $self;
    }

    /**
     * How this person relates to the PEP status: self, family or associate.
     *
     * * `SELF` - Self
     * * `FAMILY` - Family member
     * * `ASSOCIATE` - Close associate
     *
     * @param PepRelationship|value-of<PepRelationship>|null $pepRelationship
     */
    public function withPepRelationship(
        PepRelationship|string|null $pepRelationship
    ): self {
        $self = clone $this;
        $self['pepRelationship'] = $pepRelationship;

        return $self;
    }

    /**
     * PEP tier of this match (national / regional / local / international).
     *
     * * `TIER_1` - Tier 1 (national)
     * * `TIER_2` - Tier 2 (regional)
     * * `TIER_3` - Tier 3 (local / SOE)
     * * `INTERNATIONAL_ORG` - International organization
     *
     * @param PepTier|value-of<PepTier>|null $pepTier
     */
    public function withPepTier(PepTier|string|null $pepTier): self
    {
        $self = clone $this;
        $self['pepTier'] = $pepTier;

        return $self;
    }

    public function withSoeLegalForm(?string $soeLegalForm): self
    {
        $self = clone $this;
        $self['soeLegalForm'] = $soeLegalForm;

        return $self;
    }

    /**
     * Percentage of government ownership, when reported.
     */
    public function withSoeOwnershipPercentage(
        ?float $soeOwnershipPercentage
    ): self {
        $self = clone $this;
        $self['soeOwnershipPercentage'] = $soeOwnershipPercentage;

        return $self;
    }

    /**
     * Immediate parent or controlling government entity.
     */
    public function withSoeParentEntity(?string $soeParentEntity): self
    {
        $self = clone $this;
        $self['soeParentEntity'] = $soeParentEntity;

        return $self;
    }

    /**
     * Nature of this match's government relationship (ownership level or control without ownership).
     *
     * * `WHOLLY_OWNED` - Wholly state-owned
     * * `MAJORITY_OWNED` - Majority state-owned
     * * `MINORITY_OWNED` - Minority state-owned
     * * `STATE_CONTROLLED` - State-controlled
     * * `GOVERNMENT_LINKED` - Government-linked
     *
     * @param SoeRelationshipType|value-of<SoeRelationshipType>|null $soeRelationshipType
     */
    public function withSoeRelationshipType(
        SoeRelationshipType|string|null $soeRelationshipType
    ): self {
        $self = clone $this;
        $self['soeRelationshipType'] = $soeRelationshipType;

        return $self;
    }

    public function withSourceDate(?\DateTimeInterface $sourceDate): self
    {
        $self = clone $this;
        $self['sourceDate'] = $sourceDate;

        return $self;
    }

    public function withSourceName(?string $sourceName): self
    {
        $self = clone $this;
        $self['sourceName'] = $sourceName;

        return $self;
    }

    /**
     * * `news` - News
     * * `icij` - ICIJ
     * * `enforcement` - Enforcement.
     *
     * @param SourceType|value-of<SourceType> $sourceType
     */
    public function withSourceType(SourceType|string $sourceType): self
    {
        $self = clone $this;
        $self['sourceType'] = $sourceType;

        return $self;
    }

    public function withText(?string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    public function withTextEn(?string $textEn): self
    {
        $self = clone $this;
        $self['textEn'] = $textEn;

        return $self;
    }

    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    public function withTitleEn(?string $titleEn): self
    {
        $self = clone $this;
        $self['titleEn'] = $titleEn;

        return $self;
    }

    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}

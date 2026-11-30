<?php

declare(strict_types=1);

namespace Businessradar\Services;

use Businessradar\Client;
use Businessradar\Companies\CompanyCreateFeedbackParams\FeedbackType;
use Businessradar\Companies\CompanyCreateParams\Country;
use Businessradar\Companies\CompanyGetMissingCompanyInvestigationResponse;
use Businessradar\Companies\CompanyGetResponse;
use Businessradar\Companies\CompanyListAttributeChangesResponse;
use Businessradar\Companies\CompanyListMissingCompanyInvestigationsResponse;
use Businessradar\Companies\CompanyListResponse;
use Businessradar\Companies\CompanyMatchResponse;
use Businessradar\Companies\CompanyNewFeedbackResponse;
use Businessradar\Companies\CompanyNewMissingCompanyInvestigationResponse;
use Businessradar\Companies\Registration;
use Businessradar\Core\Exceptions\APIException;
use Businessradar\Core\Util;
use Businessradar\NextKey;
use Businessradar\PortfolioCompanyDetailRequest;
use Businessradar\RequestOptions;
use Businessradar\ServiceContracts\CompaniesContract;

/**
 * @phpstan-import-type PortfolioCompanyDetailRequestShape from \Businessradar\PortfolioCompanyDetailRequest
 * @phpstan-import-type RequestOpts from \Businessradar\RequestOptions
 */
final class CompaniesService implements CompaniesContract
{
    /**
     * @api
     */
    public CompaniesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CompaniesRawService($client);
    }

    /**
     * @api
     *
     * ### Register Company (Asynchronous)
     *
     * Register a new company to Business Radar. The main way is the
     * `registration_candidate_id` returned by [GET
     * /companies](/ext/v3/#/ext/ext_v3_companies_list) or [GET
     * /companies/match](/ext/v3/#/ext/ext_v3_companies_match_retrieve);
     * `registration_number` (with `country`) or `primary_name` (with `country`) are
     * also accepted. Once posted, Business Radar processes the request in the
     * background.
     *
     * To check the progress and/or retrieve the final result, you can use the [GET
     * /registrations/{registration_id}](/ext/v3/#/ext/ext_v3_registrations_retrieve)
     * endpoint.
     *
     * If the company is already registered, the existing registration will be
     * returned.
     *
     * @param PortfolioCompanyDetailRequest|PortfolioCompanyDetailRequestShape|null $company ### Portfolio Company Detail (Simplified)
     *
     * A lightweight data structure for company identification (UUID, DUNS, Name, Country)
     * @param Country|value-of<Country>|null $country
     * @param string|null $customerReference customer reference for the client to understand relationship
     * @param string $registrationCandidateID the reference number of the company to register, as returned by a company search or match result
     * @param bool $submitInvestigationWhenNotIdentified with this option enabled a missing company investigation is submitted automatically when the registration cannot be identified, instead of failing with company not found
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        PortfolioCompanyDetailRequest|array|null $company = null,
        Country|string|null $country = null,
        ?string $customerReference = null,
        ?string $dunsNumber = null,
        ?string $primaryName = null,
        ?string $registrationCandidateID = null,
        ?string $registrationNumber = null,
        ?bool $submitInvestigationWhenNotIdentified = null,
        RequestOptions|array|null $requestOptions = null,
    ): Registration {
        $params = Util::removeNulls(
            [
                'company' => $company,
                'country' => $country,
                'customerReference' => $customerReference,
                'dunsNumber' => $dunsNumber,
                'primaryName' => $primaryName,
                'registrationCandidateID' => $registrationCandidateID,
                'registrationNumber' => $registrationNumber,
                'submitInvestigationWhenNotIdentified' => $submitInvestigationWhenNotIdentified,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Retrieve Company Information
     *
     * Fetch detailed information about a specific company using its `external_id`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $externalID,
        RequestOptions|array|null $requestOptions = null
    ): CompanyGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($externalID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Search Companies
     *
     * Search for companies across internal and external databases.
     *
     * - A nonempty `query` with at most one `country` uses Dun & Bradstreet
     * unless a website domain or additional filters require internal search.
     *
     * - A resolved website domain, multiple countries, no query, or additional
     * filters (like `portfolio_id`) select internal search. `registration_number`,
     * `include_annotations`, `page_size`, and `next_key` do not change routing.
     *
     * The results include an `external_id` if the company is already registered in
     * Business Radar, and always a `registration_candidate_id`: register or add a
     * result via [POST /companies](/ext/v3/#/ext/ext_v3_companies_create) using that
     * id.
     *
     * `page_size` defaults to 50 and accepts integers from 1 through 100;
     * invalid sizes or filters raise `ValidationError` (400). Internal results
     * support `next_key` continuation; undecodable cursors raise `ValidationError`.
     * Dun & Bradstreet requests are capped at 50, ignore `next_key`, and return
     * a null cursor with `total_results` equal to the returned result count.
     *
     * Dun & Bradstreet 404 responses become empty results. Its throttling,
     * invalid-input, and connection exceptions propagate, as do internal search
     * errors. Website parsing failures fall back to the supplied URL unchanged.
     *
     * `min_created_at`, `max_created_at`, `min_updated_at` and `max_updated_at`
     * filter on when a company was added or last updated (inclusive, ISO 8601,
     * UTC). They use internal search, sort results by that timestamp, and cannot
     * be combined with `query`.
     *
     * @param list<string> $country ISO 2-letter Country Code (e.g., NL, US)
     * @param list<string> $dunsNumber 9-digit Dun And Bradstreet Number (can be multiple)
     * @param bool $isListed Filter on publicly listed companies (has a `ticker_symbol`)
     * @param \DateTimeInterface $maxCreatedAt Companies added at or before this time (inclusive). ISO 8601, UTC when no offset is given, millisecond precision. Cannot be combined with `query`.
     * @param \DateTimeInterface $maxUpdatedAt Companies updated at or before this time (inclusive). ISO 8601, UTC when no offset is given, millisecond precision. Cannot be combined with `query`.
     * @param \DateTimeInterface $minCreatedAt Companies added at or after this time (inclusive). ISO 8601, UTC when no offset is given, millisecond precision. Cannot be combined with `query`.
     * @param \DateTimeInterface $minUpdatedAt Companies updated at or after this time (inclusive). ISO 8601, UTC when no offset is given, millisecond precision. Cannot be combined with `query`.
     * @param string $nextKey A cursor value used for pagination. Include the `next_key` value from your previous request to retrieve the subsequent page of results. If this value is `null`, the first page of results is returned.
     * @param int $pageSize Number of results per page. Default 50, max 100. Dun & Bradstreet results (no other filters besides `query`/`country`) are capped at 50 and do not support continuation.
     * @param list<string> $portfolioID Filter companies belonging to specific Portfolio IDs (UUID)
     * @param string $query custom search query to text search all companies
     * @param list<string> $registrationNumber Local Registration Number (can be multiple)
     * @param string $websiteURL Website URL to search for the company
     * @param RequestOpts|null $requestOptions
     *
     * @return NextKey<CompanyListResponse>
     *
     * @throws APIException
     */
    public function list(
        ?array $country = null,
        ?array $dunsNumber = null,
        ?bool $isListed = null,
        ?\DateTimeInterface $maxCreatedAt = null,
        ?\DateTimeInterface $maxUpdatedAt = null,
        ?\DateTimeInterface $minCreatedAt = null,
        ?\DateTimeInterface $minUpdatedAt = null,
        ?string $nextKey = null,
        ?int $pageSize = null,
        ?array $portfolioID = null,
        ?string $query = null,
        ?array $registrationNumber = null,
        ?string $websiteURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): NextKey {
        $params = Util::removeNulls(
            [
                'country' => $country,
                'dunsNumber' => $dunsNumber,
                'isListed' => $isListed,
                'maxCreatedAt' => $maxCreatedAt,
                'maxUpdatedAt' => $maxUpdatedAt,
                'minCreatedAt' => $minCreatedAt,
                'minUpdatedAt' => $minUpdatedAt,
                'nextKey' => $nextKey,
                'pageSize' => $pageSize,
                'portfolioID' => $portfolioID,
                'query' => $query,
                'registrationNumber' => $registrationNumber,
                'websiteURL' => $websiteURL,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Submit Company Feedback
     *
     * Submit feedback about a specific company. If feedback already exists for
     * the same company and profile, the existing record is updated.
     *
     * Optionally provide a `notification_email` to be notified when the feedback
     * is resolved.
     *
     * @param FeedbackType|value-of<FeedbackType> $feedbackType * `NOT_ENOUGH_NEWS` - Not Enough News
     * * `COMPANY_NAME_OUTDATED` - Company Name Outdated
     * * `INCORRECT_COMPANY_WEBSITE` - Incorrect Company Website
     * * `MISSING_REGISTRATION_NUMBER` - Missing Registration Number
     * * `MISSING_TRADE_NAME` - Missing Trade Name
     * * `INCORRECT_TRADE_NAME` - Incorrect Trade Name
     * * `NOT_ENOUGH_REVIEWS` - Not Enough Reviews
     * * `OUTDATED_CORPORATE_LINKAGE` - Outdated Corporate Linkage
     * * `INCORRECT_CORPORATE_LINKAGE` - Incorrect Corporate Linkage
     * * `OTHER` - Other
     * @param string|null $notificationEmail email address to notify when feedback is resolved
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createFeedback(
        string $company,
        FeedbackType|string $feedbackType,
        ?string $comment = null,
        ?string $notificationEmail = null,
        ?string $tradeName = null,
        RequestOptions|array|null $requestOptions = null,
    ): CompanyNewFeedbackResponse {
        $params = Util::removeNulls(
            [
                'company' => $company,
                'feedbackType' => $feedbackType,
                'comment' => $comment,
                'notificationEmail' => $notificationEmail,
                'tradeName' => $tradeName,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createFeedback(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Submit Missing Company Investigation (Asynchronous)
     *
     * Submit a new investigation for a company that could not be found. Once
     * submitted, Business Radar processes the investigation in the background.
     *
     * To check the progress and/or retrieve the final result, you can use the GET
     * endpoint.
     *
     * @param \Businessradar\Companies\CompanyCreateMissingCompanyInvestigationParams\Country|value-of<\Businessradar\Companies\CompanyCreateMissingCompanyInvestigationParams\Country> $country * `AF` - Afghanistan
     * * `AX` - Aland Islands
     * * `AL` - Albania
     * * `DZ` - Algeria
     * * `AS` - American Samoa
     * * `AD` - Andorra
     * * `AO` - Angola
     * * `AI` - Anguilla
     * * `AQ` - Antarctica
     * * `AG` - Antigua and Barbuda
     * * `AR` - Argentina
     * * `AM` - Armenia
     * * `AW` - Aruba
     * * `AU` - Australia
     * * `AT` - Austria
     * * `AZ` - Azerbaijan
     * * `BS` - Bahamas
     * * `BH` - Bahrain
     * * `BD` - Bangladesh
     * * `BB` - Barbados
     * * `BY` - Belarus
     * * `BE` - Belgium
     * * `BZ` - Belize
     * * `BJ` - Benin
     * * `BM` - Bermuda
     * * `BT` - Bhutan
     * * `BO` - Bolivia
     * * `BQ` - Bonaire
     * * `BA` - Bosnia and Herzegovina
     * * `BW` - Botswana
     * * `BV` - Bouvet Island
     * * `BR` - Brazil
     * * `IO` - British Indian Ocean Territory
     * * `BN` - Brunei Darussalam
     * * `BG` - Bulgaria
     * * `BF` - Burkina Faso
     * * `BI` - Burundi
     * * `CV` - Cabo Verde
     * * `KH` - Cambodia
     * * `CM` - Cameroon
     * * `CA` - Canada
     * * `KY` - Cayman Islands
     * * `CF` - Central African Republic
     * * `TD` - Chad
     * * `CL` - Chile
     * * `CN` - China
     * * `CX` - Christmas Island
     * * `CC` - Cocos Keeling Islands
     * * `CO` - Colombia
     * * `KM` - Comoros
     * * `CG` - Congo
     * * `CD` - Congo Democratic Republic
     * * `CK` - Cook Islands
     * * `CR` - Costa Rica
     * * `CI` - Cote d'Ivoire
     * * `HR` - Croatia
     * * `CU` - Cuba
     * * `CW` - Curacao
     * * `CY` - Cyprus
     * * `CZ` - Czechia
     * * `DK` - Denmark
     * * `DJ` - Djibouti
     * * `DM` - Dominica
     * * `DO` - Dominican Republic
     * * `EC` - Ecuador
     * * `EG` - Egypt
     * * `SV` - El Salvador
     * * `GQ` - Equatorial Guinea
     * * `ER` - Eritrea
     * * `EE` - Estonia
     * * `SZ` - Eswatini
     * * `ET` - Ethiopia
     * * `FK` - Falkland Islands
     * * `FO` - Faroe Islands
     * * `FJ` - Fiji
     * * `FI` - Finland
     * * `FR` - France
     * * `GF` - French Guiana
     * * `PF` - French Polynesia
     * * `TF` - French Southern Territories
     * * `GA` - Gabon
     * * `GM` - Gambia
     * * `GE` - Georgia
     * * `DE` - Germany
     * * `GH` - Ghana
     * * `GI` - Gibraltar
     * * `GR` - Greece
     * * `GL` - Greenland
     * * `GD` - Grenada
     * * `GP` - Guadeloupe
     * * `GU` - Guam
     * * `GT` - Guatemala
     * * `GG` - Guernsey
     * * `GN` - Guinea
     * * `GW` - Guinea-Bissau
     * * `GY` - Guyana
     * * `HT` - Haiti
     * * `HM` - Heard Island and McDonald Islands
     * * `VA` - Holy See
     * * `HN` - Honduras
     * * `HK` - Hong Kong
     * * `HU` - Hungary
     * * `IS` - Iceland
     * * `IN` - India
     * * `ID` - Indonesia
     * * `IR` - Iran (Islamic Republic of)
     * * `IQ` - Iraq
     * * `IE` - Ireland
     * * `IM` - Isle of Man
     * * `IL` - Israel
     * * `IT` - Italy
     * * `JM` - Jamaica
     * * `JP` - Japan
     * * `JE` - Jersey
     * * `JO` - Jordan
     * * `KZ` - Kazakhstan
     * * `KE` - Kenya
     * * `KI` - Kiribati
     * * `KP` - Korea (the Democratic People's Republic of)
     * * `KR` - Korea (the Republic of)
     * * `XK` - Kosovo
     * * `KW` - Kuwait
     * * `KG` - Kyrgyzstan
     * * `LA` - Lao People's Democratic Republic
     * * `LV` - Latvia
     * * `LB` - Lebanon
     * * `LS` - Lesotho
     * * `LR` - Liberia
     * * `LY` - Libya
     * * `LI` - Liechtenstein
     * * `LT` - Lithuania
     * * `LU` - Luxembourg
     * * `MO` - Macao
     * * `MG` - Madagascar
     * * `MW` - Malawi
     * * `MY` - Malaysia
     * * `MV` - Maldives
     * * `ML` - Mali
     * * `MT` - Malta
     * * `MH` - Marshall Islands
     * * `MQ` - Martinique
     * * `MR` - Mauritania
     * * `MU` - Mauritius
     * * `YT` - Mayotte
     * * `MX` - Mexico
     * * `FM` - Micronesia
     * * `MD` - Moldova
     * * `MC` - Monaco
     * * `MN` - Mongolia
     * * `ME` - Montenegro
     * * `MS` - Montserrat
     * * `MA` - Morocco
     * * `MZ` - Mozambique
     * * `MM` - Myanmar
     * * `NA` - Namibia
     * * `NR` - Nauru
     * * `NP` - Nepal
     * * `NL` - Netherlands
     * * `NC` - New Caledonia
     * * `NZ` - New Zealand
     * * `NI` - Nicaragua
     * * `NE` - Niger
     * * `NG` - Nigeria
     * * `NU` - Niue
     * * `NF` - Norfolk Island
     * * `MK` - North Macedonia
     * * `MP` - Northern Mariana Islands
     * * `NO` - Norway
     * * `OM` - Oman
     * * `PK` - Pakistan
     * * `PW` - Palau
     * * `PS` - Palestine, State of
     * * `PA` - Panama
     * * `PG` - Papua New Guinea
     * * `PY` - Paraguay
     * * `PE` - Peru
     * * `PH` - Philippines
     * * `PN` - Pitcairn
     * * `PL` - Poland
     * * `PT` - Portugal
     * * `PR` - Puerto Rico
     * * `QA` - Qatar
     * * `RE` - Réunion
     * * `RO` - Romania
     * * `RU` - Russian Federation
     * * `RW` - Rwanda
     * * `BL` - Saint Barthélemy
     * * `SH` - Saint Helena
     * * `KN` - Saint Kitts and Nevis
     * * `LC` - Saint Lucia
     * * `MF` - Saint Martin
     * * `PM` - Saint Pierre and Miquelon
     * * `VC` - Saint Vincent and the Grenadines
     * * `WS` - Samoa
     * * `SM` - San Marino
     * * `ST` - Sao Tome and Principe
     * * `SA` - Saudi Arabia
     * * `SN` - Senegal
     * * `RS` - Serbia
     * * `SC` - Seychelles
     * * `SL` - Sierra Leone
     * * `SG` - Singapore
     * * `SX` - Sint Maarten
     * * `SK` - Slovakia
     * * `SI` - Slovenia
     * * `SB` - Solomon Islands
     * * `SO` - Somalia
     * * `ZA` - South Africa
     * * `GS` - South Georgia and the South Sandwich Islands
     * * `SS` - South Sudan
     * * `ES` - Spain
     * * `LK` - Sri Lanka
     * * `SD` - Sudan
     * * `SR` - Suriname
     * * `SJ` - Svalbard and Jan Mayen
     * * `SE` - Sweden
     * * `CH` - Switzerland
     * * `SY` - Syrian Arab Republic
     * * `TW` - Taiwan
     * * `TJ` - Tajikistan
     * * `TZ` - Tanzania
     * * `TH` - Thailand
     * * `TL` - Timor-Leste
     * * `TG` - Togo
     * * `TK` - Tokelau
     * * `TO` - Tonga
     * * `TT` - Trinidad and Tobago
     * * `TN` - Tunisia
     * * `TR` - Turkey
     * * `TM` - Turkmenistan
     * * `TC` - Turks and Caicos Islands
     * * `TV` - Tuvalu
     * * `UG` - Uganda
     * * `UA` - Ukraine
     * * `AE` - United Arab Emirates
     * * `GB` - United Kingdom
     * * `UM` - United States Minor Outlying Islands
     * * `US` - United States of America
     * * `UY` - Uruguay
     * * `UZ` - Uzbekistan
     * * `VU` - Vanuatu
     * * `VE` - Venezuela
     * * `VN` - Viet Nam
     * * `VG` - Virgin Islands
     * * `VI` - Virgin Islands
     * * `WF` - Wallis and Futuna
     * * `EH` - Western Sahara
     * * `YE` - Yemen
     * * `ZM` - Zambia
     * * `ZW` - Zimbabwe
     * @param string $legalName official name of the company as registered in legal documents
     * @param string|null $addressPhone Phone number should include international code prefix, e.g., +31.
     * @param string|null $description any additional notes or details about the company
     * @param string|null $officerName name of the primary officer or CEO of the company
     * @param string|null $officerTitle title or position of the named officer in the company
     * @param string|null $tradeName alternate name the company might use in its operations, distinct from the legal name
     * @param string|null $websiteURL provide the official website of the company if available
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createMissingCompanyInvestigation(
        \Businessradar\Companies\CompanyCreateMissingCompanyInvestigationParams\Country|string $country,
        string $legalName,
        ?string $addressNumber = null,
        ?string $addressPhone = null,
        ?string $addressPlace = null,
        ?string $addressPostal = null,
        ?string $addressRegion = null,
        ?string $addressStreet = null,
        ?string $description = null,
        ?string $officerName = null,
        ?string $officerTitle = null,
        ?string $tradeName = null,
        ?string $websiteURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): CompanyNewMissingCompanyInvestigationResponse {
        $params = Util::removeNulls(
            [
                'country' => $country,
                'legalName' => $legalName,
                'addressNumber' => $addressNumber,
                'addressPhone' => $addressPhone,
                'addressPlace' => $addressPlace,
                'addressPostal' => $addressPostal,
                'addressRegion' => $addressRegion,
                'addressStreet' => $addressStreet,
                'description' => $description,
                'officerName' => $officerName,
                'officerTitle' => $officerTitle,
                'tradeName' => $tradeName,
                'websiteURL' => $websiteURL,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createMissingCompanyInvestigation(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### List Company Updates
     *
     * Retrieve a list of attribute changes for companies. This allows monitoring how
     * company data has evolved over time.
     *
     * @param \DateTimeInterface $maxCreatedAt filter updates created at or before this time
     * @param \DateTimeInterface $minCreatedAt filter updates created at or after this time
     * @param string $nextKey A cursor value used for pagination. Include the `next_key` value from your previous request to retrieve the subsequent page of results. If this value is `null`, the first page of results is returned.
     * @param int $pageSize Number of results per page. Default 50, max 100.
     * @param RequestOpts|null $requestOptions
     *
     * @return NextKey<CompanyListAttributeChangesResponse>
     *
     * @throws APIException
     */
    public function listAttributeChanges(
        ?\DateTimeInterface $maxCreatedAt = null,
        ?\DateTimeInterface $minCreatedAt = null,
        ?string $nextKey = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): NextKey {
        $params = Util::removeNulls(
            [
                'maxCreatedAt' => $maxCreatedAt,
                'minCreatedAt' => $minCreatedAt,
                'nextKey' => $nextKey,
                'pageSize' => $pageSize,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listAttributeChanges(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Missing Company Investigations
     *
     * List existing investigations or submit a new one for a company that could not be
     * found.
     *
     * @param string $nextKey A cursor value used for pagination. Include the `next_key` value from your previous request to retrieve the subsequent page of results. If this value is `null`, the first page of results is returned.
     * @param int $pageSize Number of results per page. Default 50, max 100.
     * @param RequestOpts|null $requestOptions
     *
     * @return NextKey<CompanyListMissingCompanyInvestigationsResponse>
     *
     * @throws APIException
     */
    public function listMissingCompanyInvestigations(
        ?string $nextKey = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): NextKey {
        $params = Util::removeNulls(
            ['nextKey' => $nextKey, 'pageSize' => $pageSize]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listMissingCompanyInvestigations(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Match a Single Company
     *
     * Resolve a set of identifying details to the single best-matching company.
     *
     * Provide as many identifying details as you have. At least one of `name`,
     * `duns_number`, `registration_number` or `customer_reference` is required, and a
     * `country` must accompany a `name` or `registration_number` lookup. More fields
     * (address, telephone, url, email) yield a more confident match.
     *
     * Matching happens in two stages:
     *
     * - **Internal first.** A `customer_reference` mapped to one of your portfolio
     * companies, or a `duns_number` we already track, returns that Business Radar
     * company immediately — no Dun & Bradstreet lookup is performed.
     *
     * - **Dun & Bradstreet fallback.** Otherwise the details are matched against
     * Dun & Bradstreet's Cleanse Match API and the single best candidate is
     * returned, even if the company is not yet registered in Business Radar.
     *
     * The result is a company object. `external_id` is set when the company is
     * already tracked in Business Radar and `null` when it only exists at Dun &
     * Bradstreet. Every result also carries a `registration_candidate_id`: register
     * or add it via [POST /companies](/ext/v3/#/ext/ext_v3_companies_create) using
     * that id.
     *
     * Returns `404` when no company can be matched.
     *
     * @param string $addressCounty county
     * @param string $addressLocality city / locality
     * @param string $addressRegion region / state / province
     * @param int $confidenceLowerLevelThresholdValue minimum Dun & Bradstreet confidence code (1-10)
     * @param string $country ISO 2-letter Country Code (e.g., NL, US).
     * @param string $customerReference your own reference linking to a tracked company
     * @param string $dunsNumber 9-digit Dun And Bradstreet Number to match
     * @param string $email company email address
     * @param string $name company name to match
     * @param string $postalCode postal / ZIP code
     * @param string $registrationNumber local Registration Number
     * @param string $registrationNumberType type of the registration number
     * @param string $streetAddressLine1 first line of the street address
     * @param string $streetAddressLine2 second line of the street address
     * @param string $telephoneNumber telephone number
     * @param string $url company website URL
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function match(
        ?string $addressCounty = null,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?int $confidenceLowerLevelThresholdValue = null,
        ?string $country = null,
        ?string $customerReference = null,
        ?string $dunsNumber = null,
        ?string $email = null,
        ?string $name = null,
        ?string $postalCode = null,
        ?string $registrationNumber = null,
        ?string $registrationNumberType = null,
        ?string $streetAddressLine1 = null,
        ?string $streetAddressLine2 = null,
        ?string $telephoneNumber = null,
        ?string $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): CompanyMatchResponse {
        $params = Util::removeNulls(
            [
                'addressCounty' => $addressCounty,
                'addressLocality' => $addressLocality,
                'addressRegion' => $addressRegion,
                'confidenceLowerLevelThresholdValue' => $confidenceLowerLevelThresholdValue,
                'country' => $country,
                'customerReference' => $customerReference,
                'dunsNumber' => $dunsNumber,
                'email' => $email,
                'name' => $name,
                'postalCode' => $postalCode,
                'registrationNumber' => $registrationNumber,
                'registrationNumberType' => $registrationNumberType,
                'streetAddressLine1' => $streetAddressLine1,
                'streetAddressLine2' => $streetAddressLine2,
                'telephoneNumber' => $telephoneNumber,
                'url' => $url,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->match(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Retrieve Missing Company Investigation
     *
     * Fetch details about a specific missing company investigation using its
     * `external_id`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveMissingCompanyInvestigation(
        string $externalID,
        RequestOptions|array|null $requestOptions = null
    ): CompanyGetMissingCompanyInvestigationResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveMissingCompanyInvestigation($externalID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * ### Retrieve Registration Information
     *
     * Fetch details about a specific company registration request using its
     * `registration_id`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRegistration(
        string $registrationID,
        RequestOptions|array|null $requestOptions = null
    ): Registration {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveRegistration($registrationID, requestOptions: $requestOptions);

        return $response->parse();
    }
}

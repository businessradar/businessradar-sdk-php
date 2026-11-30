<?php

declare(strict_types=1);

namespace Businessradar\Services;

use Businessradar\Client;
use Businessradar\Companies\CompanyCreateFeedbackParams;
use Businessradar\Companies\CompanyCreateFeedbackParams\FeedbackType;
use Businessradar\Companies\CompanyCreateMissingCompanyInvestigationParams;
use Businessradar\Companies\CompanyCreateParams;
use Businessradar\Companies\CompanyCreateParams\Country;
use Businessradar\Companies\CompanyGetMissingCompanyInvestigationResponse;
use Businessradar\Companies\CompanyGetResponse;
use Businessradar\Companies\CompanyListAttributeChangesParams;
use Businessradar\Companies\CompanyListAttributeChangesResponse;
use Businessradar\Companies\CompanyListMissingCompanyInvestigationsParams;
use Businessradar\Companies\CompanyListMissingCompanyInvestigationsResponse;
use Businessradar\Companies\CompanyListParams;
use Businessradar\Companies\CompanyListResponse;
use Businessradar\Companies\CompanyMatchParams;
use Businessradar\Companies\CompanyMatchResponse;
use Businessradar\Companies\CompanyNewFeedbackResponse;
use Businessradar\Companies\CompanyNewMissingCompanyInvestigationResponse;
use Businessradar\Companies\Registration;
use Businessradar\Core\Contracts\BaseResponse;
use Businessradar\Core\Exceptions\APIException;
use Businessradar\Core\Util;
use Businessradar\NextKey;
use Businessradar\PortfolioCompanyDetailRequest;
use Businessradar\RequestOptions;
use Businessradar\ServiceContracts\CompaniesRawContract;

/**
 * @phpstan-import-type PortfolioCompanyDetailRequestShape from \Businessradar\PortfolioCompanyDetailRequest
 * @phpstan-import-type RequestOpts from \Businessradar\RequestOptions
 */
final class CompaniesRawService implements CompaniesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   company?: PortfolioCompanyDetailRequest|PortfolioCompanyDetailRequestShape|null,
     *   country?: value-of<Country>,
     *   customerReference?: string|null,
     *   dunsNumber?: string|null,
     *   primaryName?: string|null,
     *   registrationCandidateID?: string,
     *   registrationNumber?: string|null,
     *   submitInvestigationWhenNotIdentified?: bool,
     * }|CompanyCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Registration>
     *
     * @throws APIException
     */
    public function create(
        array|CompanyCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ext/v3/companies',
            body: (object) $parsed,
            options: $options,
            convert: Registration::class,
        );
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
     * @return BaseResponse<CompanyGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $externalID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ext/v3/companies/%1$s', $externalID],
            options: $requestOptions,
            convert: CompanyGetResponse::class,
        );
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
     * @param array{
     *   country?: list<string>,
     *   dunsNumber?: list<string>,
     *   isListed?: bool,
     *   maxCreatedAt?: \DateTimeInterface,
     *   maxUpdatedAt?: \DateTimeInterface,
     *   minCreatedAt?: \DateTimeInterface,
     *   minUpdatedAt?: \DateTimeInterface,
     *   nextKey?: string,
     *   pageSize?: int,
     *   portfolioID?: list<string>,
     *   query?: string,
     *   registrationNumber?: list<string>,
     *   websiteURL?: string,
     * }|CompanyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NextKey<CompanyListResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|CompanyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ext/v3/companies',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'dunsNumber' => 'duns_number',
                    'isListed' => 'is_listed',
                    'maxCreatedAt' => 'max_created_at',
                    'maxUpdatedAt' => 'max_updated_at',
                    'minCreatedAt' => 'min_created_at',
                    'minUpdatedAt' => 'min_updated_at',
                    'nextKey' => 'next_key',
                    'pageSize' => 'page_size',
                    'portfolioID' => 'portfolio_id',
                    'registrationNumber' => 'registration_number',
                    'websiteURL' => 'website_url',
                ],
            ),
            options: $options,
            convert: CompanyListResponse::class,
            page: NextKey::class,
        );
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
     * @param array{
     *   company: string,
     *   feedbackType: value-of<FeedbackType>,
     *   comment?: string|null,
     *   notificationEmail?: string|null,
     *   tradeName?: string|null,
     * }|CompanyCreateFeedbackParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CompanyNewFeedbackResponse>
     *
     * @throws APIException
     */
    public function createFeedback(
        array|CompanyCreateFeedbackParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyCreateFeedbackParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ext/v3/companies/feedback/',
            body: (object) $parsed,
            options: $options,
            convert: CompanyNewFeedbackResponse::class,
        );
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
     * @param array{
     *   country: value-of<CompanyCreateMissingCompanyInvestigationParams\Country>,
     *   legalName: string,
     *   addressNumber?: string|null,
     *   addressPhone?: string|null,
     *   addressPlace?: string|null,
     *   addressPostal?: string|null,
     *   addressRegion?: string|null,
     *   addressStreet?: string|null,
     *   description?: string|null,
     *   officerName?: string|null,
     *   officerTitle?: string|null,
     *   tradeName?: string|null,
     *   websiteURL?: string|null,
     * }|CompanyCreateMissingCompanyInvestigationParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CompanyNewMissingCompanyInvestigationResponse>
     *
     * @throws APIException
     */
    public function createMissingCompanyInvestigation(
        array|CompanyCreateMissingCompanyInvestigationParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyCreateMissingCompanyInvestigationParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'ext/v3/companies/investigations',
            body: (object) $parsed,
            options: $options,
            convert: CompanyNewMissingCompanyInvestigationResponse::class,
        );
    }

    /**
     * @api
     *
     * ### List Company Updates
     *
     * Retrieve a list of attribute changes for companies. This allows monitoring how
     * company data has evolved over time.
     *
     * @param array{
     *   maxCreatedAt?: \DateTimeInterface,
     *   minCreatedAt?: \DateTimeInterface,
     *   nextKey?: string,
     *   pageSize?: int,
     * }|CompanyListAttributeChangesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NextKey<CompanyListAttributeChangesResponse>>
     *
     * @throws APIException
     */
    public function listAttributeChanges(
        array|CompanyListAttributeChangesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyListAttributeChangesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ext/v3/companies/attribute_changes',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'maxCreatedAt' => 'max_created_at',
                    'minCreatedAt' => 'min_created_at',
                    'nextKey' => 'next_key',
                    'pageSize' => 'page_size',
                ],
            ),
            options: $options,
            convert: CompanyListAttributeChangesResponse::class,
            page: NextKey::class,
        );
    }

    /**
     * @api
     *
     * ### Missing Company Investigations
     *
     * List existing investigations or submit a new one for a company that could not be
     * found.
     *
     * @param array{
     *   nextKey?: string, pageSize?: int
     * }|CompanyListMissingCompanyInvestigationsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<NextKey<CompanyListMissingCompanyInvestigationsResponse>>
     *
     * @throws APIException
     */
    public function listMissingCompanyInvestigations(
        array|CompanyListMissingCompanyInvestigationsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyListMissingCompanyInvestigationsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ext/v3/companies/investigations',
            query: Util::array_transform_keys(
                $parsed,
                ['nextKey' => 'next_key', 'pageSize' => 'page_size']
            ),
            options: $options,
            convert: CompanyListMissingCompanyInvestigationsResponse::class,
            page: NextKey::class,
        );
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
     * @param array{
     *   addressCounty?: string,
     *   addressLocality?: string,
     *   addressRegion?: string,
     *   confidenceLowerLevelThresholdValue?: int,
     *   country?: string,
     *   customerReference?: string,
     *   dunsNumber?: string,
     *   email?: string,
     *   name?: string,
     *   postalCode?: string,
     *   registrationNumber?: string,
     *   registrationNumberType?: string,
     *   streetAddressLine1?: string,
     *   streetAddressLine2?: string,
     *   telephoneNumber?: string,
     *   url?: string,
     * }|CompanyMatchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CompanyMatchResponse>
     *
     * @throws APIException
     */
    public function match(
        array|CompanyMatchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CompanyMatchParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'ext/v3/companies/match/',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'addressCounty' => 'address_county',
                    'addressLocality' => 'address_locality',
                    'addressRegion' => 'address_region',
                    'confidenceLowerLevelThresholdValue' => 'confidence_lower_level_threshold_value',
                    'customerReference' => 'customer_reference',
                    'dunsNumber' => 'duns_number',
                    'postalCode' => 'postal_code',
                    'registrationNumber' => 'registration_number',
                    'registrationNumberType' => 'registration_number_type',
                    'streetAddressLine1' => 'street_address_line1',
                    'streetAddressLine2' => 'street_address_line2',
                    'telephoneNumber' => 'telephone_number',
                ],
            ),
            options: $options,
            convert: CompanyMatchResponse::class,
        );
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
     * @return BaseResponse<CompanyGetMissingCompanyInvestigationResponse>
     *
     * @throws APIException
     */
    public function retrieveMissingCompanyInvestigation(
        string $externalID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ext/v3/companies/investigations/%1$s', $externalID],
            options: $requestOptions,
            convert: CompanyGetMissingCompanyInvestigationResponse::class,
        );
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
     * @return BaseResponse<Registration>
     *
     * @throws APIException
     */
    public function retrieveRegistration(
        string $registrationID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['ext/v3/registrations/%1$s', $registrationID],
            options: $requestOptions,
            convert: Registration::class,
        );
    }
}

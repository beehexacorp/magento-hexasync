<?php
/*
 * Copyright © 2023 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Api\Data;

interface StoreInformationDataInterface
{
    public const FIELD_NAME         = 'name';

    public const FIELD_PHONE        = 'phone';

    public const FIELD_HOURS        = 'hours';

    public const FIELD_STREET_LINE1 = 'street_line1';

    public const FIELD_STREET_LINE2 = 'street_line2';

    public const FIELD_CITY         = 'city';

    public const FIELD_POSTCODE     = 'postcode';

    public const FIELD_REGION_ID    = 'region_id';

    public const FIELD_COUNTRY_ID   = 'country_id';

    public const FIELD_VAT_NUMBER   = 'vat_number';

    public const FIELD_STORE_ID     = 'store_id';

    public const FIELD_STORE_CODE   = 'store_code';

    /**
     * Get name
     *
     * @return ?string
     */
    public function getName(): ?string;

    /**
     * Get phone
     *
     * @return ?string
     */
    public function getPhone(): ?string;

    /**
     * Get hours
     *
     * @return ?string
     */
    public function getHours(): ?string;

    /**
     * Get street line1
     *
     * @return ?string
     */
    public function getStreetLine1(): ?string;

    /**
     * Get street line2
     *
     * @return ?string
     */
    public function getStreetLine2(): ?string;

    /**
     * Get city
     *
     * @return ?string
     */
    public function getCity(): ?string;

    /**
     * Get postcode
     *
     * @return ?string
     */
    public function getPostcode(): ?string;

    /**
     * Get region id
     *
     * @return ?string
     */
    public function getRegionId(): ?string;

    /**
     * Get country id
     *
     * @return ?string
     */
    public function getCountryId(): ?string;

    /**
     * Get vat number
     *
     * @return ?string
     */
    public function getVatNumber(): ?string;

    /**
     * Get store id
     *
     * @return ?string
     */
    public function getStoreId(): ?string;

    /**
     * Get store code
     *
     * @return ?string
     */
    public function getStoreCode(): ?string;

    /**
     * Set name
     *
     * @param $name
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setName($name): \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set phone
     *
     * @param $phone
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setPhone($phone): \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set hours
     *
     * @param $hours
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setHours($hours): \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set street line1
     *
     * @param $street_line1
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setStreetLine1($street_line1):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set street line2
     *
     * @param $street_line2
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setStreetLine2($street_line2):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set city
     *
     * @param $city
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setCity($city):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set postcode
     *
     * @param $postcode
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setPostcode($postcode):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set region id
     *
     * @param $region_id
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setRegionId($region_id):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set country id
     *
     * @param $country_id
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setCountryId($country_id):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set vat number
     *
     * @param $vat_number
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setVatNumber($vat_number):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set store id
     *
     * @param $storeId
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setStoreId($storeId):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;

    /**
     * Set store code
     *
     * @param $storeCode
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function setStoreCode($storeCode):\Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;
}

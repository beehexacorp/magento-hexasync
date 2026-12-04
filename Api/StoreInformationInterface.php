<?php
/*
 * Copyright © 2023 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Api;

interface StoreInformationInterface
{
    /**
     * Get list
     *
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface[]
     */
    public function getList();

    /**
     * Get
     *
     * @param string $storeId
     * @return \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface
     */
    public function get(string $storeId): \Beehexa\HexaSync\Api\Data\StoreInformationDataInterface;
}

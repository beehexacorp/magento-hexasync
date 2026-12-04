<?php
/*
 * Copyright © 2022 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Api;

interface HexaSyncIntegrationInterface
{
    /**
     * Saving connector info
     *
     * @param \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface $connector
     * @return \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface
     */
    public function saveConnectorInfo(\Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface $connector): \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface;

    /**
     * Getting Connector information
     *
     * @param ?string $storeId
     * @return \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface
     */
    public function getConnectorInfo(?string $storeId): \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterface;

    /**
     * Generate integration
     *
     * @return \Magento\Integration\Model\Integration
     */
    public function generateIntegration(): \Magento\Integration\Model\Integration;

    /**
     * Integration named by the hexasync/integration_name setting
     *
     * The returned model has no id when the integration does not exist yet.
     *
     * @return \Magento\Integration\Model\Integration
     */
    public function getIntegration(): \Magento\Integration\Model\Integration;
}

<?php
/*
 * Copyright © 2022 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Model;

use Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterfaceFactory;
use Beehexa\HexaSync\Helper\Data as BeehexaData;
use Beehexa\HexaSync\Helper\RegisterInformation;

class Context
{
    /**
     * @var BeehexaData
     */
    protected BeehexaData $beehexaHelper;

    /**
     * @var RegisterInformation
     */
    protected RegisterInformation $registerInformation;

    /**
     * @var HexaSyncInfoDataInterfaceFactory
     */
    protected HexaSyncInfoDataInterfaceFactory $hexaSyncInfoDataInterfaceFactory;

    /**
     * Context constructor
     *
     * @param BeehexaData $beehexaHelper
     * @param RegisterInformation $registerInformation
     * @param HexaSyncInfoDataInterfaceFactory $hexaSyncInfoDataInterfaceFactory
     */
    public function __construct(
        BeehexaData                      $beehexaHelper,
        RegisterInformation              $registerInformation,
        HexaSyncInfoDataInterfaceFactory $hexaSyncInfoDataInterfaceFactory
    ) {
        $this->beehexaHelper = $beehexaHelper;
        $this->hexaSyncInfoDataInterfaceFactory = $hexaSyncInfoDataInterfaceFactory;
        $this->registerInformation = $registerInformation;
    }

    /**
     * Getter for HexaSyncInfoDataInterfaceFactory
     *
     * @return HexaSyncInfoDataInterfaceFactory
     */
    public function getHexaSyncInfoDataInterfaceFactory(): \Beehexa\HexaSync\Api\Data\HexaSyncInfoDataInterfaceFactory
    {
        return $this->hexaSyncInfoDataInterfaceFactory;
    }

    /**
     * Getter for BeehexaData
     *
     * @return BeehexaData
     */
    public function getBeehexaHelper(): \Beehexa\HexaSync\Helper\Data
    {
        return $this->beehexaHelper;
    }

    /**
     * Getter for RegisterInformation
     *
     * @return RegisterInformation
     */
    public function getRegisterHelper(): \Beehexa\HexaSync\Helper\RegisterInformation
    {
        return $this->registerInformation;
    }
}

<?php
/*
 * Copyright © 2022 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Plugin\Block\Adminhtml;

use Beehexa\HexaSync\Api\HexaSyncIntegrationInterface;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\LayoutInterface;
use Magento\Integration\Block\Adminhtml\Integration;

/**
 * Adds the "Generate HexaSync User" button to System → Integrations while the integration does not exist
 */
class IntegrationPlugin
{
    /**
     * @var HexaSyncIntegrationInterface
     */
    private HexaSyncIntegrationInterface $hexaSyncManagement;

    /**
     * @var UrlInterface
     */
    private UrlInterface $urlBuilder;

    /**
     * @var Json
     */
    private Json $json;

    /**
     * Constructor
     *
     * @param HexaSyncIntegrationInterface $hexaSyncManagement
     * @param UrlInterface $urlBuilder
     * @param Json $json
     */
    public function __construct(
        HexaSyncIntegrationInterface $hexaSyncManagement,
        UrlInterface $urlBuilder,
        Json $json
    ) {
        $this->hexaSyncManagement = $hexaSyncManagement;
        $this->urlBuilder = $urlBuilder;
        $this->json = $json;
    }

    /**
     * Register the button before the toolbar collects the button list
     *
     * The controller only accepts POST, so the button posts through mage/dataPost (which adds the form key).
     *
     * @param Integration $subject
     * @param LayoutInterface $layout
     * @return null
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeSetLayout(Integration $subject, LayoutInterface $layout)
    {
        if ($this->hexaSyncManagement->getIntegration()->getId()) {
            return null;
        }

        $post = $this->json->serialize([
            'action' => $this->urlBuilder->getUrl('hexasync/integration/regenerate'),
            'data' => new \stdClass(),
        ]);
        $message = $this->json->serialize((string)__('Generate HexaSync Integration User?'));
        $subject->addButton(
            'generate_hexasync_integration',
            [
                'label' => __('Generate HexaSync User'),
                'class' => 'generate-hexasync-integration',
                'onclick' => "require(['Magento_Ui/js/modal/confirm', 'mage/dataPost'], function (confirm, dataPost) {"
                    . "confirm({content: {$message}, actions: {confirm: function () {"
                    . "dataPost().postData({$post});"
                    . '}}});});',
            ]
        );

        return null;
    }
}

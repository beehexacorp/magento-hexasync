<?php
/*
 * Copyright © 2022 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\HexaSync\Controller\Adminhtml\Integration;

use Beehexa\HexaSync\Api\HexaSyncIntegrationInterface;
use Exception;
use Magento\Backend\App\Action as BackendAction;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Filter\StripTags;

class Regenerate extends BackendAction implements HttpPostActionInterface
{
    /**
     * Authorization level of a basic admin session
     */
    public const ADMIN_RESOURCE = 'Magento_Integration::integrations';

    /**
     * @var HexaSyncIntegrationInterface
     */
    protected HexaSyncIntegrationInterface $hexaSyncManagement;

    /**
     * @var StripTags
     */
    protected StripTags $stripTags;

    /**
     * Constructor
     *
     * @param Context $context
     * @param HexaSyncIntegrationInterface $hexaSyncManagement
     * @param StripTags $stripTags
     */
    public function __construct(
        Context                      $context,
        HexaSyncIntegrationInterface $hexaSyncManagement,
        StripTags                    $stripTags
    ) {
        parent::__construct($context);
        $this->hexaSyncManagement = $hexaSyncManagement;
        $this->stripTags = $stripTags;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        if ($this->getRequest()->isAjax()) {
            $result = [
                'success' => false,
                'errorMessage' => '',
            ];
            try {
                $this->hexaSyncManagement->generateIntegration();
                $result['success'] = true;
            } catch (AlreadyExistsException $e) {
                $result['errorMessage'] = $e->getMessage();
            } catch (Exception $e) {
                $message = __($e->getMessage());
                $result['errorMessage'] = $this->stripTags->filter($message);
            }

            /** @var Json $resultJson */
            $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON);
            return $resultJson->setData($result);
        } else {
            try {
                $this->hexaSyncManagement->generateIntegration();
                $this->messageManager->addSuccessMessage(__("The account was generated successfully."));
            } catch (Exception $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
            }

            /** @var Redirect $resultRedirect */
            $resultRedirect = $this->resultRedirectFactory->create();
            return $resultRedirect->setPath('adminhtml/integration');
        }
    }
}

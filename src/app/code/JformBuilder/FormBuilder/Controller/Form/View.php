<?php
/**
 * Copyright © JformBuilder. All rights reserved.
 */

declare(strict_types=1);

namespace JformBuilder\FormBuilder\Controller\Form;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\RequestInterface;

class View implements HttpGetActionInterface
{
    public function __construct(
        private readonly PageFactory $resultPageFactory,
        private readonly RequestInterface $request
    ) {
    }

    public function execute(): ResultInterface
    {
        $formId = (int) $this->request->getParam('id');

        if (!$formId) {
            $resultRedirect = $this->resultPageFactory->create();
            $resultRedirect->setHttpResponseCode(404);
            return $resultRedirect;
        }

        $resultPage = $this->resultPageFactory->create();

        return $resultPage;
    }
}

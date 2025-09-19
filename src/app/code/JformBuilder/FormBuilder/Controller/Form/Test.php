<?php
declare(strict_types=1);

namespace JformBuilder\FormBuilder\Controller\Form;

use Magento\Framework\App\Action\HttpGetActionInterface;

class Test implements HttpGetActionInterface
{
    public function __construct(
        private readonly \Magento\Framework\App\Response\Http $response
    ) {
    }

    public function execute()
    {
        $this->response->setBody("Form Builder Test Controller Works!");
        return $this->response;
    }
}

<?php
namespace JformBuilder\FormBuilder\Controller\Adminhtml\Form;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Registry;

class Edit extends Action
{
    protected $resultPageFactory;
    protected $coreRegistry;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        Registry $coreRegistry
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    public function execute()
    {
        // Example: Load your model here and register it
        $model = $this->_objectManager->create('JformBuilder\FormBuilder\Model\Form');
        $id = 14;
        if ($id) {
            $model->load($id);
        }
        $this->coreRegistry->register('jformbuilder_form', $model);

        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('Edit Form'));
        return $resultPage;
    }
}

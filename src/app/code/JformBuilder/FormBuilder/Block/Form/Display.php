<?php
/**
 * Copyright © JformBuilder. All rights reserved.
 */

declare(strict_types=1);

namespace JformBuilder\FormBuilder\Block\Form;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Data\Form\FormKey;

class Display extends Template
{
    public function __construct(
        Template\Context $context,
        private readonly ResourceConnection $resourceConnection,
        private readonly SerializerInterface $serializer,
        private readonly FormKey $formKey,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getFormId(): int
    {
        return (int) $this->getRequest()->getParam('id', 9);
    }

    public function getFormData(): ?array
    {
        $connection = $this->resourceConnection->getConnection();
        $tableName = $this->resourceConnection->getTableName('form_builder_forms');
        $select = $connection->select()
            ->from($tableName)
            ->where('form_id = ?', $this->getFormId())
            ->where('status = ?', 1);

        $formData = $connection->fetchRow($select);
        if ($formData && isset($formData['form_config'])) {
            $formData['form_config'] = $this->serializer->unserialize($formData['form_config']);
        }
        return $formData ?: null;
    }

    public function getSubmitUrl(): string
    {
        return $this->getUrl('formbuilder/form/submit');
    }

    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }
}

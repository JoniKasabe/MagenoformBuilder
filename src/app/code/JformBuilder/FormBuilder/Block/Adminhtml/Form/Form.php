<?php
namespace JformBuilder\FormBuilder\Block\Adminhtml\Form\Edit;

use Magento\Backend\Block\Widget\Form\Generic;

class Form extends Generic
{
    protected function _prepareForm()
    {
        $model = $this->_coreRegistry->registry('jformbuilder_form');
        $form = $this->_formFactory->create();
        $form->setHtmlIdPrefix('formbuilder_');

        $fieldset = $form->addFieldset('base_fieldset', [
            'legend' => __('Form Information'),
            'class' => 'fieldset-wide'
        ]);

        // Example: Add a title field
        $fieldset->addField('title', 'text', [
            'name' => 'title',
            'label' => __('Title'),
            'required' => true,
        ]);

        // Example: Add a description field
        $fieldset->addField('description', 'textarea', [
            'name' => 'description',
            'label' => __('Description'),
            'required' => false,
        ]);

        $form->setValues($model ? $model->getData() : []);
        $this->setForm($form);
        return parent::_prepareForm();
    }

    public function getFormConfigArray(): array
    {
        $config = $this->getData('form_config');
        if ($config) {
            $array = json_decode($config, true);
            return is_array($array) ? $array : [];
        }
        return [];
    }

}

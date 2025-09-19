<?php
/**
 * Copyright © JformBuilder. All rights reserved.
 */

declare(strict_types=1);

namespace JformBuilder\FormBuilder\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Submission extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('form_builder_submissions', 'submission_id');
    }
}

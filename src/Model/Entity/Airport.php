<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Airport extends Entity
{
    protected array $_virtual = ['display_name'];

    protected function _getDisplayName(): string
    {
        return sprintf('%s - (%s)', (string)$this->name, (string)$this->code);
    }
}

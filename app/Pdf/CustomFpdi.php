<?php

namespace App\Pdf;

use setasign\Fpdi\Fpdi;

class CustomFpdi extends Fpdi
{
    public ?int $customCreationDate = null;
    public ?int $customModificationDate = null;

    public function setCustomCreationDate(?int $timestamp): void
    {
        $this->customCreationDate = $timestamp;
    }

    public function setCustomModificationDate(?int $timestamp): void
    {
        $this->customModificationDate = $timestamp;
    }

    protected function _putinfo()
    {
        if ($this->customCreationDate !== null) {
            $this->CreationDate = $this->customCreationDate;
        }

        if ($this->customModificationDate !== null) {
            $date = @date('YmdHisO', $this->customModificationDate);
            $this->metadata['ModDate'] = 'D:' . substr($date, 0, -2) . "'" . substr($date, -2) . "'";
        }

        parent::_putinfo();
    }
}


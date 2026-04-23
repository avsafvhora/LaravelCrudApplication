<?php

namespace App\Models\Traits\Attribute;

/**
 * Trait UserAttribute
 * @package App\Models\Traits\Attribute
 */
trait UserAttribute{

    public function getEditButtonAttribute(){
        retrun '<a href=".'route('product.edit')''." class="btn btn-info">Info</a>';
    }
}
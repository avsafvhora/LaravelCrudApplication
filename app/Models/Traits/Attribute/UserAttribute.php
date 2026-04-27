<?php

namespace App\Models\Traits\Attribute;

/**
 * Trait UserAttribute
 * @package App\Models\Traits\Attribute
 */
trait UserAttribute{

    public function getEditButtonAttribute(){
        return '<a href="'. route('Product.edit', $this->id) .'" class="btn btn-info btn-sm">Edit</a>';
    }

    public function getDeleteButtonAttribute(){
        return '<form action="'.route('Product.delete', $this->id).'" method="POST" style="display:inline;">
            '.csrf_field().'
            '.method_field('DELETE').'
            <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm(\'Are you sure?\')">
                Delete
            </button>
        </form>';
    }

    /**
     * @return string
     */

    public function getActionButtonsAttribute() : string
    {
        $buttons = '';
        $buttons .= '<li class="ms-2">' . $this->getEditButtonAttribute() .'</li>';
        
        $buttons .= '<li class="ms-2">' . $this->getDeleteButtonAttribute() .'</li>';

        return '<ul class="action-col-wrapper d-flex direction-row" style="list-style: none;">'. $buttons .'</ul>';
    }
}
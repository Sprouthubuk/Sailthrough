<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'area', 'area_other', 'message', 'source'];

    public function areaLabel(): string
    {
        return $this->area === 'Other' && $this->area_other ? $this->area_other : $this->area;
    }
}

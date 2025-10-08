<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfirmQuotation extends Model
{
    protected $fillable = ['quotation_id', 'confirmed_by'];

    public function quotation()
    {
        return $this->belongsTo(\App\Models\Quotation::class);
    }
}

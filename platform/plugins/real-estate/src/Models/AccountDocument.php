<?php

namespace Botble\RealEstate\Models;

use Botble\Base\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountDocument extends BaseModel
{
    protected $table = 're_account_documents';

    protected $fillable = [
        'account_id',
        'account_type',
        'sub_type',
        'civilite',
        'birth_place',
        'nationality',
        'address',
        'city',
        'id_document_type',
        'id_document_recto',
        'id_document_verso',
        'photo_selfie',
        'service_description',
        'legal_form',
        'sector',
        'company_address',
        'company_city',
        'company_phone',
        'company_email',
        'company_website',
        'company_logo',
        'representative_name',
        'representative_function',
        'representative_email',
        'representative_phone',
        'validation_status',
        'rejection_reason',
    ];

    protected $casts = [
        'validation_status' => 'string',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}

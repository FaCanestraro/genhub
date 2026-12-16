<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyUser extends Model
{
    protected $table = 'company_user';

    protected $fillable = ['company_id', 'user_id', 'role_id', 'is_owner', 'is_pending'];

    // is_pending: convite ainda não aceito pelo usuário; não dá acesso à empresa.
    protected $casts = ['is_owner' => 'boolean', 'is_pending' => 'boolean'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}

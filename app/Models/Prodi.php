<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prodi extends Model
{
    protected $fillable = ['nama'];

    public function mahasiswas(): HasMany
    {
        return $this->hasMany(Mahasiswas::class);
    }
}

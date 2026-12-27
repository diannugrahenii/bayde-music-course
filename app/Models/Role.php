<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'role';
    protected $primaryKey = 'id_role';

    // Tambahkan nama kolom lain ke $fillable jika tabel role memiliki kolom selain nama_role
    protected $fillable = [
        'nama_role',
    ];

    public function stafs(): BelongsToMany
    {
        return $this->belongsToMany(Staf::class, 'staf_role', 'id_role', 'id_staf');
    }
}
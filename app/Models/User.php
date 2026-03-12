<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\ShortUrl;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasGrant(string $name): bool
    {
        return (bool) DB::table('grant_roles')
            ->join('grants', 'grant_roles.grant_id', '=', 'grants.id')
            ->where('grant_roles.role_id', $this->role_id)
            ->where('grants.name', $name)
            ->value('grants.id');
    }

    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class, 'created_by');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function roleName(): ?string
    {
        return $this->role_id ? DB::table('roles')->where('id', $this->role_id)->value('name') : null;
    }

    public function isSuperAdmin(): bool
    {
        return $this->roleName() === 'SuperAdmin';
    }

    public function isAdmin(): bool
    {
        return $this->roleName() === 'Admin';
    }

    public function isMember(): bool
    {
        return $this->roleName() === 'Member';
    }
}

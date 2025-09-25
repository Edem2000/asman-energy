<?php

namespace App\Models\User;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Company\Company;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $middle_name
 * @property string $email
 * @property string $description
 * @property string $department
 * @property string $phone
 * @property string $password
 * @property string $state
 * @property string $language
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property int $login_counter
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property int|null $company_id
 * @property \App\Models\Company\Company|null $company
 * @property int|null $created_by
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $guard_name = 'web';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'department',
        'description',
        'phone',
        'email',
        'email_verified_at',
        'password',
        'state',
        'last_login_at',
        'language',
        'company_id',
        'created_by',
        'login_counter',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'login_counter' => 'integer',
        'company_id' => 'integer',
    ];

    protected $appends = ['role'];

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

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_user')
            ->withTimestamps()
            ->withPivot(['assigned_by']);
    }

    public function companyIds(): array
    {
        return $this->companies()->pluck('companies.id')->all();
    }

    public function getRoleAttribute(): ?string
    {
        return $this->getRoleNames()->first();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}

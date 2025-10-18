<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * أنواع المستخدمين داخل النظام
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_EMPLOYER = 'employer';
    const ROLE_JOBSEEKER = 'jobseeker';

    /**
     * الأعمدة القابلة للتعبئة (fillable)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * الأعمدة التي يتم إخفاؤها عند التحويل إلى JSON
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل بعض الأعمدة إلى أنواع محددة
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * التحقق من نوع المستخدم (role)
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isEmployer(): bool
    {
        return $this->role === self::ROLE_EMPLOYER;
    }

    public function isJobSeeker(): bool
    {
        return $this->role === self::ROLE_JOBSEEKER;
    }


    public function jobs()
{
    return $this->hasMany(Job::class);
}

public function applications()
{
    return $this->hasMany(Application::class);
}

}

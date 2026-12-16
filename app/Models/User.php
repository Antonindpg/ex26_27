<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;                

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'dni',
        'phone',
        'email_verified_at',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    //Funcions per a tornar el nom i cognom amb la primera lletra en majúscula i guardar-los en majúscules
    public function firstname(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return ucfirst($value);
            }, // Torna el títol amb la primera en maiúscules
            set: function ($value) {
                return strtoupper($value);
            }  // Guarda el títol en minúscules
        );
    }

    public function lastname(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return ucfirst($value);
            }, // Torna el títol amb la primera en maiúscules
            set: function ($value) {
                return strtoupper($value);
            }  // Guarda el títol en minúscules
        );
    }

    public function email(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                return strtolower($value);
            }  // Guarda el email en minúscules
        );
    }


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

    // Relacions entre taules:
    public function role()
    {
        return $this->belongsTo(Role::class);  // N:1
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withPivot('created_at', 'updated_at', 'description', 'status', 'priority');  // M:N
    }

    // Mètodes per comprovar rols
    public function isAdmin(): bool
    {
        return $this->role_id == Role::where('name', 'admin')->first()->id;
    }
}

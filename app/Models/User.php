<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'document_type',
        'document_number',
        'phone',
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

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    /**
     * Get the formatted document type
     */
    public function getFormattedDocumentTypeAttribute(): string
    {
        return match($this->document_type) {
            'CC' => 'Cédula de Ciudadanía',
            'TI' => 'Tarjeta de Identidad',
            'CE' => 'Cédula de Extranjería',
            'PEP' => 'PEP',
            'PPT' => 'Permiso por Protección Temporal',
            default => 'No especificado'
        };
    }

    /**
     * Get full document information
     */
    public function getFullDocumentAttribute(): string
    {
        if (!$this->document_type || !$this->document_number) {
            return 'No especificado';
        }
        
        return $this->formatted_document_type . ': ' . $this->document_number;
    }

    /**
     * Find user by document number for authentication
     */
    public static function findByDocument($documentNumber)
    {
        return static::where('document_number', $documentNumber)->first();
    }

    /**
     * Get the primary identifier for display (document number)
     */
    public function getPrimaryIdentifierAttribute(): string
    {
        return $this->document_number ?? $this->email;
    }
}

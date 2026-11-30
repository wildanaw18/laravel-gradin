<?php

namespace App\Models;

use App\Enums\VehicleType;
use Database\Factories\CourierFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Courier extends Model
{
    /** @use HasFactory<CourierFactory> */
    use HasFactory;

    public const int MIN_LEVEL = 1;

    public const int MAX_LEVEL = 5;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'level',
        'vehicle_type',
        'license_plate',
        'area',
        'is_active',
        'registered_at',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'level' => self::MIN_LEVEL,
        'is_active' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'vehicle_type' => VehicleType::class,
            'is_active' => 'boolean',
            'registered_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Courier $courier): void {
            if (empty($courier->code)) {
                $courier->code = self::generateUniqueCode();
            }

            if (empty($courier->registered_at)) {
                $courier->registered_at = now();
            }
        });
    }

    /**
     * Generate a unique courier code (e.g., KUR-8F3A2B).
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = 'KUR-'.Str::upper(Str::random(6));
        } while (self::query()->where('code', $code)->exists());

        return $code;
    }

    /**
     * Filter couriers by multi-word name search (or single-token code match).
     *
     * Example: "budi agung" matches "Budiono Hadi Agung".
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $trimmed = trim((string) $search);
        if ($trimmed === '') {
            return $query;
        }

        $tokens = preg_split('/\s+/', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
        if (empty($tokens)) {
            return $query;
        }

        return $query->where(function (Builder $outerQuery) use ($tokens): void {
            $outerQuery->where(function (Builder $nameQuery) use ($tokens): void {
                foreach ($tokens as $token) {
                    $escaped = self::escapeLike(mb_strtolower($token));
                    $nameQuery->whereRaw('LOWER(name) LIKE ?', ["%{$escaped}%"]);
                }
            });

            if (count($tokens) === 1) {
                $escapedSingle = self::escapeLike(mb_strtolower($tokens[0]));
                $outerQuery->orWhereRaw('LOWER(code) LIKE ?', ["%{$escapedSingle}%"]);
            }
        });
    }

    /**
     * Filter couriers by one or more levels (1-5).
     *
     * @param  list<int>  $levels
     */
    public function scopeFilterByLevels(Builder $query, array $levels): Builder
    {
        if (empty($levels)) {
            return $query;
        }

        return $query->whereIn('level', $levels);
    }

    private static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}

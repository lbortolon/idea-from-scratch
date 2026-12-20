<?php

declare(strict_types=1);

namespace App\Models;

use App\IdeaStatus;
use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => IdeaStatus::PENDING,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function steps()
    {
        return $this->hasMany(Step::class);
    }

    protected function casts(): array
    {
        return [
            'links' => AsArrayObject::class,
            'status' => IdeaStatus::class,
        ];
    }

    public static function statusCounts(User $user): Collection
    {
        $statusCases = IdeaStatus::cases();

        $statusCounts = $user
            ->ideas()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // GROUP BY restituisce solo gli status presenti nel DB:
        // qui si riparte da tutti i case dell'enum, con 0 per quelli senza idee.
        return collect($statusCases)
            ->mapWithKeys(fn ($status) => [
                $status->value => $statusCounts->get($status->value, 0),
            ]
            )
            ->put('all', $user->ideas()->count());
    }
}

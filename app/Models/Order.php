<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STAGES = ['Pending Design', 'Design Approved', 'In Production', 'Quality Check', 'Ready for Delivery', 'Delivered'];

    protected $guarded = [];

    protected $casts = ['start_date' => 'date', 'due_date' => 'date'];

    public function client() { return $this->belongsTo(Client::class); }

    public function product() { return $this->belongsTo(Product::class); }

    public function craftsman() { return $this->belongsTo(User::class, 'craftsman_id'); }

    public function designer() { return $this->belongsTo(User::class, 'designer_id'); }

    public function revisions() { return $this->hasMany(DesignRevision::class)->latest(); }

    public function invoice() { return $this->hasOne(Invoice::class); }

    /** Orders still occupying the workshop (everything before "Ready for Delivery"). */
    public function scopeActive($q)
    {
        return $q->whereIn('status', array_slice(self::STAGES, 0, 4));
    }

    /** Single source of truth for who may see which order. */
    public function scopeVisibleTo($q, User $u)
    {
        return match ($u->role) {
            'client' => $q->whereHas('client', fn ($c) => $c->where('user_id', $u->id)),
            'craftsman' => $q->where('craftsman_id', $u->id),
            'designer' => $q->where('designer_id', $u->id),
            default => $q,
        };
    }

    public function canBeSeenBy(User $u): bool
    {
        return static::whereKey($this->id)->visibleTo($u)->exists();
    }

    /** Material shortage + craftsman capacity check. Returns a list of human-readable problems. */
    public static function problems($productId, $qty, $craftsmanId, $start, $due, $ignoreOrderId = null): array
    {
        $problems = [];

        if ($productId && ($product = Product::with('material')->find($productId)) && $product->material) {
            $need = $product->material_per_unit * $qty;
            if ($product->material->stock < $need) {
                $problems[] = "Not enough {$product->material->name}: need {$need} {$product->material->unit}, have {$product->material->stock}.";
            }
        }

        if ($craftsmanId && $start && $due && ($craftsman = User::find($craftsmanId))) {
            $load = static::active()
                ->where('craftsman_id', $craftsmanId)
                ->where('start_date', '<=', $due)
                ->where('due_date', '>=', $start)
                ->when($ignoreOrderId, fn ($q) => $q->where('id', '!=', $ignoreOrderId))
                ->count();
            if ($load >= $craftsman->capacity) {
                $problems[] = "{$craftsman->name} is at capacity ({$load}/{$craftsman->capacity} orders) for those dates.";
            }
        }

        return $problems;
    }
}

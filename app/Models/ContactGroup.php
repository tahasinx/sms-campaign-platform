<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class ContactGroup extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'list_type',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'contact_group_contact')
            ->withTimestamps();
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class, 'campaign_contact_group')
            ->withTimestamps();
    }

    public function getSelfDuplicatesCountAttribute(): int
    {
        // Count contacts with duplicate phone numbers within this group
        return DB::table('contact_group_contact')
            ->join('contacts', 'contact_group_contact.contact_id', '=', 'contacts.id')
            ->where('contact_group_contact.contact_group_id', $this->id)
            ->select('contacts.phone_number', DB::raw('COUNT(*) as count'))
            ->groupBy('contacts.phone_number')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->sum('count') - $this->contacts()->distinct('phone_number')->count();
    }

    public function getComparativeDuplicatesCountAttribute(): int
    {
        // Count contacts that exist in other groups (comparative duplicates)
        $groupContactIds = $this->contacts()->pluck('contacts.id');
        
        if ($groupContactIds->isEmpty()) {
            return 0;
        }

        return DB::table('contact_group_contact')
            ->whereIn('contact_id', $groupContactIds)
            ->where('contact_group_id', '!=', $this->id)
            ->distinct('contact_id')
            ->count();
    }

    public function getDncCountAttribute(): int
    {
        // Count contacts in this group that are in DNC list
        $phoneNumbers = $this->contacts()->pluck('phone_number');
        
        if ($phoneNumbers->isEmpty()) {
            return 0;
        }

        return DB::table('dnc_lists')
            ->where('user_id', $this->user_id)
            ->whereIn('phone_number', $phoneNumbers)
            ->count();
    }

    public function getVerifiedCountAttribute(): int
    {
        // Count verified contacts (you can add a verified field to contacts table later)
        return $this->contacts()->where('is_active', true)->count();
    }
}

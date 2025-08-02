<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\JournalEntryLine
 *
 * @property int $id
 * @property int $journal_entry_id
 * @property int $account_id
 * @property float $debit
 * @property float $credit
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\JournalEntry $journalEntry
 * @property-read \App\Models\Account $account
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine query()
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereJournalEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereDebit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JournalEntryLine whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class JournalEntryLine extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'journal_entry_id',
        'account_id',
        'debit',
        'credit',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
    ];

    /**
     * Get the journal entry that owns the line.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    /**
     * Get the account that owns the line.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
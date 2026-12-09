<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A message sent through the landing page contact form. */
class Enquiry extends Model
{
    protected $fillable = ['name', 'email', 'company', 'phone', 'service', 'budget', 'message', 'ip_address', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    /** WhatsApp link for the enquirer's phone number, assuming Malaysia when no country code is given. */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        if (strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '6'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }
}

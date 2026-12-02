<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    // TODO 2: kolom yang boleh diisi lewat mass assignment (dipakai MemberSeeder & Member::create)
    protected $fillable = ['name'];

    /**
     * TODO 3: Relasi hasMany ke Book.
     * Satu Member dapat meminjam banyak Book (foreign key: books.member_id).
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}

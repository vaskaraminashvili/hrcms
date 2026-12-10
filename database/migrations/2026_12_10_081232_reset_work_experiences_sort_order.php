<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Work experience was ordered by date only, so its stored sort values are stale.
     * Zeroing them keeps the date order until someone reorders the list manually.
     */
    public function up(): void
    {
        DB::table('work_experiences')->update(['sort' => 0]);
    }
};

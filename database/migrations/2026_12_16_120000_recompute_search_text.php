<?php

use App\Models\Plant;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Iskanje po imenu ne sme več zadeti družine in tipa („rosa" je vračalo jagodo,
     * ker je njena družina rožnice), zato se iskalno besedilo izračuna na novo.
     */
    public function up(): void
    {
        Plant::query()->chunkById(200, function ($plants) {
            foreach ($plants as $plant) {
                $plant->save();
            }
        });
    }

    public function down(): void
    {
        //
    }
};

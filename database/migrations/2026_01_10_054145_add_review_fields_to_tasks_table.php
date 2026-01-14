<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('proof_file')->nullable()->after('status');
            $table->enum('review_status', ['Pending', 'UnderReview', 'Approved', 'Rejected'])
                ->default('Pending')->after('proof_file');
            $table->unsignedBigInteger('reviewed_by')->nullable()->after('review_status');
            $table->text('review_notes')->nullable()->after('reviewed_by');
            $table->timestamp('reviewed_at')->nullable()->after('review_notes');
        });
    }

    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn([
                'proof_file', 'review_status', 'reviewed_by', 'review_notes', 'reviewed_at'
            ]);
        });
    }

};

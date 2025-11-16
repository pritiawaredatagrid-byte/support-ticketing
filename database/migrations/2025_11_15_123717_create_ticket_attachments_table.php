<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('ticket_id')
                  ->constrained('tbltickets')
                  ->onDelete('cascade');

            $table->foreignId('reply_id')
                  ->nullable()
                  ->constrained('ticket_replies')
                  ->onDelete('cascade');

            $table->string('file_name');
            $table->string('file_path'); // e.g., storage/app/public/tickets/abc123.pdf
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable(); // in bytes
            $table->timestamps();

            // Index for fast lookup
            $table->index(['ticket_id', 'reply_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
    }
};
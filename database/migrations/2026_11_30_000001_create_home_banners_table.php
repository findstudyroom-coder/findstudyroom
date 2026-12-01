<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('home_banners')) {
            Schema::create('home_banners', function (Blueprint $table) {
                $table->id();
                $table->string('tag')->nullable();
                $table->string('tag_border')->nullable()->default('border-teal-400/50 bg-teal-500/10 text-teal-300');
                $table->string('title_pre')->nullable();
                $table->string('highlight');
                $table->string('title_post')->nullable();
                $table->string('btn_text')->default('Explore Now');
                $table->string('btn_link')->nullable();
                $table->string('bg_img')->nullable();
                $table->integer('order_no')->default(0);
                $table->boolean('status')->default(1);
                $table->timestamps();
            });

            // Seed initial 4 banners so admin has immediate data to edit
            DB::table('home_banners')->insert([
                [
                    'tag' => 'COACHING SPOTLIGHT',
                    'tag_border' => 'border-teal-400/50 bg-teal-500/10 text-teal-300',
                    'title_pre' => 'Top ',
                    'highlight' => 'UPSC, NEET & JEE',
                    'title_post' => ' Coaching',
                    'btn_text' => 'Explore Coaching',
                    'btn_link' => '/the-movement',
                    'bg_img' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop',
                    'order_no' => 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tag' => 'PREMIUM STUDY SPACES',
                    'tag_border' => 'border-cyan-400/50 bg-cyan-500/10 text-cyan-300',
                    'title_pre' => 'Book Silent ',
                    'highlight' => 'AC Reading',
                    'title_post' => ' Rooms',
                    'btn_text' => 'Find Study Rooms',
                    'btn_link' => '/all-libraries',
                    'bg_img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000&auto=format&fit=crop',
                    'order_no' => 2,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tag' => '1-ON-1 PERSONAL MENTORS',
                    'tag_border' => 'border-emerald-400/50 bg-emerald-500/10 text-emerald-300',
                    'title_pre' => 'Learn from ',
                    'highlight' => 'Certified Top',
                    'title_post' => ' Tutors',
                    'btn_text' => 'Find Expert Tutors',
                    'btn_link' => '/all-tutors',
                    'bg_img' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2000&auto=format&fit=crop',
                    'order_no' => 3,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tag' => 'MARTIAL ARTS & WELLNESS',
                    'tag_border' => 'border-amber-400/50 bg-amber-500/10 text-amber-300',
                    'title_pre' => 'Explore Elite ',
                    'highlight' => 'Combat & Yoga',
                    'title_post' => ' Academy',
                    'btn_text' => 'Explore Academy',
                    'btn_link' => '/sports-and-hobby',
                    'bg_img' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=2000&auto=format&fit=crop',
                    'order_no' => 4,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_banners');
    }
};

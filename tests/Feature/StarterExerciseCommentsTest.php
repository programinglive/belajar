<?php

namespace Tests\Feature;

use Tests\TestCase;

class StarterExerciseCommentsTest extends TestCase
{
    /**
     * The first starter exercise must guide a first-time learner through
     * every part of the file with numbered step comments, while leaving
     * the skeleton content they are meant to replace untouched.
     */
    public function test_personal_page_starter_explains_each_step_in_plain_language(): void
    {
        $starter = file_get_contents(public_path('learn/personal-page/starter/index.html'));

        $this->assertNotFalse($starter, 'Starter index.html should be readable');

        $positions = [];
        foreach (range(1, 8) as $step) {
            $marker = "Langkah {$step}:";
            $this->assertStringContainsString($marker, $starter, "Missing step comment: {$marker}");
            $positions[] = strpos($starter, $marker);
        }

        $sorted = $positions;
        sort($sorted);
        $this->assertSame($sorted, $positions, 'Step comments must appear in file order');

        // The skeleton learners edit must remain exactly as provided.
        $this->assertStringContainsString('<title>Profil saya</title>', $starter);
        $this->assertStringContainsString('<h1>Nama kamu</h1>', $starter);
        $this->assertStringContainsString('Tulis perkenalan singkat di sini.', $starter);
        $this->assertStringContainsString('<li>Minat pertama</li>', $starter);
        $this->assertStringContainsString('Ganti dengan link milikmu', $starter);
        $this->assertStringContainsString('<link rel="stylesheet" href="styles.css">', $starter);
    }
}

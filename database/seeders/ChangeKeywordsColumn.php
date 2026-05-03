<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectSupervision;
use App\Models\ResearchSupervision;
use Faker\Factory as Faker;

class ChangeKeywordsColumn extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $faker = Faker::create();

        // keyword pool to pick from
        $keywordPool = [
            'machine learning', 'deep learning', 'neural networks',
            'optimization', 'genetic algorithm', 'metaheuristic',
            'image segmentation', 'CNN', 'computer vision',
            'natural language processing', 'NLP', 'transformer',
            'data mining', 'big data', 'cloud computing',
            'cybersecurity', 'cryptography', 'blockchain',
            'information systems', 'decision support',
            'formal verification', 'software engineering',
            'distributed systems', 'internet of things',
            'scheduling', 'resource allocation', 'swarm intelligence',
            'codesign', 'hardware', 'embedded systems',
            'healthcare', 'medical imaging', 'bioinformatics',
        ];
        
        ProjectSupervision::all()->each(function($supervision) use ($faker, $keywordPool) {

            // pick between 3 and 6 random keywords
            $keywords = $faker->randomElements(
                $keywordPool,
                $faker->numberBetween(3, 6)
            );

            $supervision->update([
                'key_words' => implode(', ', $keywords)
            ]);
        });

        ResearchSupervision::all()->each(function($supervision) use ($faker, $keywordPool) {

            $keywords = $faker->randomElements(
                $keywordPool,
                $faker->numberBetween(3, 6)
            );

            $supervision->update([
                'key_words' => implode(', ', $keywords)
            ]);
        });

        $this->command->info('Keywords updated for all supervisions.');

    }
}

<?php

namespace Database\Seeders;

use App\Models\Interviewer;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $techNames = ['Python', 'React', 'JavaScript', 'Node.js', 'Java', 'PHP', 'Laravel', 'Angular', 'SQL', 'FastAPI', 'Django', 'GenAI', 'AWS', 'Docker'];
        $techs = collect($techNames)->mapWithKeys(function ($name) {
            $slug = str($name)->slug()->toString();
            return [$name => Technology::firstOrCreate(['slug' => $slug], ['name' => $name])];
        });

        $people = [
            ['name'=>'Ananya Menon','email'=>'ananya.demo@lurnburst.test','designation'=>'Senior Backend Developer','company'=>'Product Startup','experience_years'=>8,'bio'=>'Backend engineer focused on Python, APIs, databases and scalable systems.','location'=>'Kochi','hourly_rate'=>199,'skills'=>['Python','FastAPI','SQL','AWS']],
            ['name'=>'Rahul Nair','email'=>'rahul.demo@lurnburst.test','designation'=>'Technical Lead','company'=>'Technology Services','experience_years'=>10,'bio'=>'Technical lead helping developers improve system design, coding and interview communication.','location'=>'Trivandrum','hourly_rate'=>299,'skills'=>['React','JavaScript','Node.js','Docker']],
            ['name'=>'Meera Krishnan','email'=>'meera.demo@lurnburst.test','designation'=>'Full Stack Developer','company'=>'Digital Agency','experience_years'=>6,'bio'=>'Full-stack developer with hands-on experience in Laravel, PHP and modern frontend development.','location'=>'Remote','hourly_rate'=>199,'skills'=>['PHP','Laravel','React','SQL']],
            ['name'=>'Arjun Pillai','email'=>'arjun.demo@lurnburst.test','designation'=>'Senior Software Engineer','company'=>'Enterprise IT','experience_years'=>7,'bio'=>'Java and cloud engineer offering practical coding and architecture interview sessions.','location'=>'Bengaluru','hourly_rate'=>249,'skills'=>['Java','AWS','Docker','SQL']],
        ];

        foreach ($people as $person) {
            $skills = $person['skills']; unset($person['skills']);
            $person['is_available'] = true;
            $interviewer = Interviewer::updateOrCreate(['email'=>$person['email']], $person);
            $interviewer->technologies()->sync(collect($skills)->map(fn ($name) => $techs[$name]->id)->all());
        }
    }
}

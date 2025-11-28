<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Application;
use App\Models\Contact;
use App\Models\Interview;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::create([
            'name' => 'Lucas Demo',
            'email' => 'lucas@jobtracker.com',
            'password' => Hash::make('password'),
        ]);

        // Create companies
        $welyb = Company::create([
            'user_id' => $user->id,
            'name' => 'Welyb',
            'logo' => 'https://via.placeholder.com/150',
            'website' => 'https://welyb.io',
            'linkedin' => 'https://linkedin.com/company/welyb',
            'sector' => 'SaaS B2B',
            'size' => '50-200',
            'location' => 'Bordeaux',
            'stack' => ['NestJS', 'React', 'PostgreSQL', 'Kubernetes', 'GCP'],
            'culture' => 'Startup dynamique avec focus sur le produit',
            'glassdoor_rating' => 4.2,
        ]);

        $mediapart = Company::create([
            'user_id' => $user->id,
            'name' => 'Mediapart',
            'logo' => 'https://via.placeholder.com/150',
            'website' => 'https://mediapart.fr',
            'linkedin' => 'https://linkedin.com/company/mediapart',
            'sector' => 'Media',
            'size' => '200-500',
            'location' => 'Paris',
            'stack' => ['Symfony', 'Vue.js', 'MySQL', 'Docker'],
            'culture' => 'Indépendance éditoriale, valeurs journalistiques fortes',
            'glassdoor_rating' => 3.8,
        ]);

        $namebay = Company::create([
            'user_id' => $user->id,
            'name' => 'Namebay',
            'logo' => 'https://via.placeholder.com/150',
            'website' => 'https://namebay.com',
            'linkedin' => 'https://linkedin.com/company/namebay',
            'sector' => 'Domain Services',
            'size' => '10-50',
            'location' => 'Remote',
            'stack' => ['Laravel', 'React', 'PostgreSQL', 'Redis'],
            'culture' => 'Équipe distribuée, remote-first',
            'glassdoor_rating' => 4.5,
        ]);

        // Create contacts
        $recruiter = Contact::create([
            'company_id' => $welyb->id,
            'name' => 'Marie Dupont',
            'email' => 'marie.dupont@welyb.io',
            'phone' => '+33 6 12 34 56 78',
            'linkedin' => 'https://linkedin.com/in/mariedupont',
            'role' => 'Tech Recruiter',
            'notes' => 'Premier contact, très réactive',
        ]);

        // Create applications
        $welybApp = Application::create([
            'user_id' => $user->id,
            'company_id' => $welyb->id,
            'job_title' => 'Ingénieur Full-Stack Senior',
            'description' => 'Nous recherchons un développeur Full-Stack expérimenté.',
            'job_url' => 'https://www.welcometothejungle.com/companies/welyb/jobs',
            'required_skills' => ['NestJS', 'React', 'PostgreSQL', 'TypeScript'],
            'location' => 'Bordeaux / Remote',
            'contract_type' => 'CDI',
            'salary' => '50K-65K',
            'status' => 'phone_screen',
            'priority' => 'high',
            'match_score' => 85,
            'source' => 'Welcome to the Jungle',
            'applied_at' => now()->subDays(3),
            'notes' => 'Entreprise prometteuse, stack moderne',
        ]);

        Application::create([
            'user_id' => $user->id,
            'company_id' => $mediapart->id,
            'job_title' => 'Développeur Backend Symfony',
            'description' => 'Rejoignez l\'équipe technique de Mediapart.',
            'job_url' => 'https://www.linkedin.com/jobs/mediapart',
            'required_skills' => ['Symfony', 'PHP', 'MySQL', 'Docker'],
            'location' => 'Paris',
            'contract_type' => 'CDI',
            'salary' => '45K-55K',
            'status' => 'applied',
            'priority' => 'medium',
            'match_score' => 75,
            'source' => 'LinkedIn',
            'applied_at' => now()->subDays(12),
            'notes' => 'Valeurs journalistiques fortes',
        ]);

        Application::create([
            'user_id' => $user->id,
            'company_id' => $namebay->id,
            'job_title' => 'Lead Developer Laravel',
            'description' => 'Poste de lead developer sur notre stack Laravel/React.',
            'job_url' => 'https://namebay.com/careers',
            'required_skills' => ['Laravel', 'React', 'PostgreSQL', 'Redis'],
            'location' => 'Full Remote',
            'contract_type' => 'CDI',
            'salary' => '55K-70K',
            'status' => 'technical',
            'priority' => 'high',
            'match_score' => 90,
            'source' => 'Candidature directe',
            'applied_at' => now()->subDays(20),
            'notes' => 'Full remote, stack Laravel/React parfait',
        ]);

        // Create interview
        Interview::create([
            'application_id' => $welybApp->id,
            'contact_id' => $recruiter->id,
            'type' => 'phone_screen',
            'scheduled_at' => now()->addDays(2)->setTime(15, 0),
            'duration' => 30,
            'platform' => 'Google Meet',
            'meeting_link' => 'https://meet.google.com/abc-defg-hij',
            'preparation_notes' => "Points à mentionner:\n- Expérience CruiseTech",
            'completed' => false,
        ]);

        // Create events
        Event::create([
            'application_id' => $welybApp->id,
            'type' => 'application_created',
            'description' => 'Candidature créée',
        ]);

        Event::create([
            'application_id' => $welybApp->id,
            'type' => 'application_sent',
            'description' => 'Candidature envoyée via WTTJ',
            'metadata' => ['source' => 'WTTJ'],
        ]);

        Event::create([
            'application_id' => $welybApp->id,
            'type' => 'status_changed',
            'description' => 'Statut changé : Applied → Phone Screen',
            'metadata' => ['from' => 'applied', 'to' => 'phone_screen'],
        ]);
    }
}

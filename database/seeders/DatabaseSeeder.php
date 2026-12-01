<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(603) 555-4402',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fairmeadowcomp.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(603) 555-4402',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'office@fairmeadowcomp.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(603) 555-4402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fairmeadow Comprehensive',
            'company_phone' => '(603) 555-4402',
            'company_email' => 'hello@fairmeadowcomp.example',
            'whatsapp' => '16035554402',
            'service_area' => 'Manchester, Nashua, Bedford, Hooksett & Hillsborough County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Comprehensive Enrollment', 'sku' => 'FMC-ENR', 'category' => 'service', 'unit_cost' => 42, 'unit_price' => 395, 'stock_qty' => 999],
            ['name' => 'Pathway Planning Session', 'sku' => 'FMC-PATH', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Learning Support Block (term)', 'sku' => 'FMC-SUP', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Athletics Participation (season)', 'sku' => 'FMC-ATH', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Counseling Wellness Series', 'sku' => 'FMC-COUN', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Community Event Ticket Pack', 'sku' => 'FMC-EVT', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 30, 'stock_qty' => 999],
            ['name' => 'Student Planner & ID Lanyard', 'sku' => 'FMC-PLN', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 380],
            ['name' => 'Athletics Jersey Set', 'sku' => 'FMC-JRS', 'category' => 'supplies', 'unit_cost' => 34, 'unit_price' => 0, 'stock_qty' => 165],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rachel Kim', 'email' => 'rachel.kim@example.com', 'phone' => '(603) 555-4911', 'company' => null, 'city' => 'Manchester', 'state' => 'NH', 'zip' => '03102', 'address' => '88 Lowell St'],
            ['name' => 'Bedford Pathways Collective', 'email' => 'pathways@bedfordcoll.example', 'phone' => '(603) 555-4920', 'company' => 'Bedford Pathways Collective', 'city' => 'Bedford', 'state' => 'NH', 'zip' => '03110', 'address' => '24 South River Rd'],
            ['name' => 'Marcus Doyle', 'email' => 'marcus.doyle@example.com', 'phone' => '(603) 555-4899', 'company' => null, 'city' => 'Nashua', 'state' => 'NH', 'zip' => '03060', 'address' => '15 Main St'],
            ['name' => 'Hooksett Athletics Parents', 'email' => 'athletics@hooksettparents.example', 'phone' => '(603) 555-4888', 'company' => 'Hooksett Athletics Parents', 'city' => 'Hooksett', 'state' => 'NH', 'zip' => '03106', 'address' => '5 Veterans Dr'],
            ['name' => 'Hillsborough Service League', 'email' => 'service@hillsleague.example', 'phone' => '(603) 555-4877', 'company' => 'Hillsborough Service League', 'city' => 'Manchester', 'state' => 'NH', 'zip' => '03103', 'address' => '200 Hanover St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Forum enrollment — Kim', 'service_type' => 'forums', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 395],
            ['customer' => 1, 'title' => 'Support block — Bedford Collective', 'service_type' => 'support', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 4480],
            ['customer' => 2, 'title' => 'Athletics season — Hooksett Parents', 'service_type' => 'athletics', 'status' => 'quoted', 'sq_ft' => 24, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Pathway plan — Doyle', 'service_type' => 'pathways', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Community concert — Service League', 'service_type' => 'community', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 180, 'final_amount' => 180],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Fairmeadow ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Campus forum — Rachel Kim'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'forum',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Counseling — Marcus Doyle'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'counseling',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Pathway Fairs Should Show Support Flags',
                'excerpt' => 'Families choose faster when inclusion options are visible.',
                'cover' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fairmeadow fairs print support summaries beside course grids on the portal.",
            ],
            [
                'title' => 'Athletics Fees Belong on the Student Record',
                'excerpt' => 'Separate booster spreadsheets hide eligibility issues.',
                'cover' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP athletics lines tie physicals and fees to roster status automatically.",
            ],
            [
                'title' => 'Community Forums Need Written Follow-Ups',
                'excerpt' => 'Verbal Q&A disappears after the evening ends.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Forum RSVPs trigger registrar replies families can forward to employers.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Student overwhelmed after pathway change', 'body' => "Review support plan; offer counseling slot; notify guardians with next steps."],
            ['category' => 'issues', 'title' => 'Jersey size mismatch on athletics roster', 'body' => "Swap jersey SKU; update roster; adjust supply charge if needed."],
            ['category' => 'guides', 'title' => 'First semester at comprehensive school', 'body' => "1. Attend campus forum.
2. Lock pathway choices.
3. Register athletics or clubs.
4. Book counseling if needed.
5. Save community event dates."],
            ['category' => 'guides', 'title' => 'Updating a learning support plan', 'body' => "Open support desk.
Upload current notes.
Confirm exam access.
Schedule review date."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students and guardians.
2. Build pathway cohorts.
3. Schedule forums and counseling.
4. Track jerseys and planners.
5. Invoice fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: pathways, support, athletics, invoices.
Staff: counseling and event updates."],
            ['category' => 'troubleshoot', 'title' => 'Student planner stock depleted', 'body' => "Recount planners; release holds; reorder vendor."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}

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
                'phone' => '(404) 555-0355',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@floorcrest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0355',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'nights@floorcrest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0355',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Floorcrest Janitorial',
            'company_phone' => '(404) 555-0355',
            'company_email' => 'hello@floorcrest.example',
            'whatsapp' => '14045550355',
            'service_area' => 'Atlanta, Decatur, Marietta, Sandy Springs, Alpharetta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Nightly Clean Sq Ft', 'sku' => 'CJ-NIGHT-SF', 'category' => 'service', 'unit_cost' => 0.08, 'unit_price' => 0.18, 'stock_qty' => 999],
            ['name' => 'Floor Care Visit', 'sku' => 'CJ-FLOOR', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Day Porter Hour', 'sku' => 'CJ-PORTER-HR', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Post-Con Clean Day', 'sku' => 'CJ-POSTCON', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Paper Towel Case', 'sku' => 'SUP-PT', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Soap Cartridge Case', 'sku' => 'SUP-SOAP', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Floor Finish Gallon', 'sku' => 'SUP-FINISH', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Microfiber Bundle', 'sku' => 'SUP-MF', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Derek Holt', 'email' => 'derek@peachtreepm.example', 'phone' => '(404) 555-4801', 'company' => 'Peachtree Property Mgmt', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30303', 'address' => '100 Peachtree St'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@decaturoffice.example', 'phone' => '(404) 555-4810', 'company' => 'Decatur Office Park', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '150 E Ponce de Leon Ave'],
            ['name' => 'Tom Bridger', 'email' => 'tom@mariettamed.example', 'phone' => '(770) 555-4822', 'company' => 'Marietta Med Plaza', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '790 Church St'],
            ['name' => 'Maya Chen', 'email' => 'maya@sandyspringscorp.example', 'phone' => '(770) 555-4833', 'company' => 'Sandy Springs Corp Center', 'city' => 'Sandy Springs', 'state' => 'GA', 'zip' => '30328', 'address' => '6000 Lake Forrest Dr'],
            ['name' => 'Luis Ortega', 'email' => 'luis@alpharettatech.example', 'phone' => '(678) 555-4844', 'company' => 'Alpharetta Tech Campus', 'city' => 'Alpharetta', 'state' => 'GA', 'zip' => '30009', 'address' => '1000 Windward Pkwy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Nightly janitorial — Peachtree PM', 'service_type' => 'nightly', 'status' => 'scheduled', 'sq_ft' => 45000, 'quoted_amount' => 8100],
            ['customer' => 1, 'title' => 'Floor care cycle — Decatur Office Park', 'service_type' => 'floor', 'status' => 'in_progress', 'sq_ft' => 22000, 'quoted_amount' => 2600],
            ['customer' => 2, 'title' => 'Restroom program — Marietta Med', 'service_type' => 'restroom', 'status' => 'quoted', 'sq_ft' => 18000, 'quoted_amount' => 1900],
            ['customer' => 3, 'title' => 'Day porter — Sandy Springs Corp', 'service_type' => 'porter', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 4560, 'final_amount' => 4500],
            ['customer' => 4, 'title' => 'Post-con clean — Alpharetta Tech', 'service_type' => 'postcon', 'status' => 'invoiced', 'sq_ft' => 28000, 'quoted_amount' => 5400, 'final_amount' => 5350],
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
                    'notes' => 'Seeded demo job for Floorcrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Night kickoff — Peachtree floors 3–8'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'night',
                'starts_at' => now()->addDays(1)->setTime(22, 0),
                'ends_at' => now()->addDays(1)->setTime(4, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Floor care — Decatur lobby wax'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'floor',
                'starts_at' => now()->addDays(2)->setTime(20, 0),
                'ends_at' => now()->addDays(2)->setTime(2, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Zone Maps Belong on Every Janitorial Contract',
                'excerpt' => 'Whole-building notes skip floors.',
                'cover' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=80',
                'body' => "Floorcrest maps restrooms, kitchens, and special areas before night one.",
            ],
            [
                'title' => 'Restroom Par Levels That Prevent Dawn Surprises',
                'excerpt' => 'Empty dispensers are tickets.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track paper and soap burn rates on each site card.",
            ],
            [
                'title' => 'Post-Construction Cleans With Punch Photos',
                'excerpt' => 'Dust hides in HVAC returns.',
                'cover' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Photo checklists close handover arguments before occupancy.",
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
            ['category' => 'issues', 'title' => 'Restroom missed on night route', 'body' => "1. Review zone checklist photos.
2. Dispatch touch-up if same shift.
3. Log CAPA against crew.
4. Adjust route time next night."],
            ['category' => 'issues', 'title' => 'Alarm code rejected at entry', 'body' => "Pause entry, call after-hours contact, update job notes, resume only with confirmed access."],
            ['category' => 'guides', 'title' => 'Facility kickoff checklist', 'body' => "1. Walk zones with manager.
2. Confirm alarm and keys.
3. Photograph supply rooms.
4. Set par levels."],
            ['category' => 'guides', 'title' => 'From bid to nightly service', 'body' => "Survey.
Zone map.
Staffing.
Night one.
QA.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add facility clients.
2. Create a site contract.
3. Schedule night routes.
4. Track supply bins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sites, inventory, invoices, scheduling.
Staff: night notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Paper towel inventory shows zero', 'body' => "Return cases from closed sites. Adjust after physical count. Check open contracts."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}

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
                'phone' => '(312) 555-0271',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lanebridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@lanebridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0271',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanebridge Freight Brokerage',
            'company_phone' => '(312) 555-0271',
            'company_email' => 'hello@lanebridge.example',
            'whatsapp' => '13125550271',
            'service_area' => 'Chicago, Midwest lanes & nationwide LTL/FTL',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'LTL Quote Desk Hour', 'sku' => 'BRK-LTL-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'FTL Tender Fee', 'sku' => 'BRK-FTL-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Expedite Coordination', 'sku' => 'BRK-EXP-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Reefer Lane Setup', 'sku' => 'BRK-REF-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Carrier Vetting Packet', 'sku' => 'CAR-VET-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Cross-Dock Window Book', 'sku' => 'XD-WIN-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Load Tracking Portal Seat', 'sku' => 'TRK-SEAT-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'POD Archive Bundle', 'sku' => 'POD-ARC-1', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Ellison', 'email' => 'nora@midwestmolds.example', 'phone' => '(312) 555-3301', 'company' => 'Midwest Molds', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '1200 W Randolph'],
            ['name' => 'James Okonkwo', 'email' => 'james@greatlakespack.example', 'phone' => '(312) 555-3310', 'company' => 'Great Lakes Pack', 'city' => 'Aurora', 'state' => 'IL', 'zip' => '60505', 'address' => '400 N Broadway'],
            ['name' => 'Priya Desai', 'email' => 'ops@steelspan.example', 'phone' => '(773) 555-3399', 'company' => 'Steelspan Fabrication', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60632', 'address' => '4800 S Kedzie'],
            ['name' => 'Miles Chen', 'email' => 'miles@lakefrontfoods.example', 'phone' => '(847) 555-3188', 'company' => 'Lakefront Foods', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Sherman'],
            ['name' => 'Ava Romano', 'email' => 'ava@romeologistics.example', 'phone' => '(630) 555-3177', 'company' => 'Romeo Distribution', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '55 W Chicago Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'LTL pallets — Midwest Molds', 'service_type' => 'ltl', 'status' => 'scheduled', 'sq_ft' => 4200, 'quoted_amount' => 1850],
            ['customer' => 1, 'title' => 'FTL Chicago–Dallas — Great Lakes', 'service_type' => 'ftl', 'status' => 'in_progress', 'sq_ft' => 42000, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Rate quote — Steelspan coil', 'service_type' => 'quote', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Reefer — Lakefront Foods', 'service_type' => 'reefer', 'status' => 'completed', 'sq_ft' => 18000, 'quoted_amount' => 3100, 'final_amount' => 3050],
            ['customer' => 4, 'title' => 'Expedite — Romeo Distribution', 'service_type' => 'expedite', 'status' => 'invoiced', 'sq_ft' => 8000, 'quoted_amount' => 2200, 'final_amount' => 2200],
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
                    'notes' => 'Seeded demo job for Lanebridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Shipper intake — Midwest Molds'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Carrier kickoff — Great Lakes FTL'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Accessorials That Sink LTL Quotes',
                'excerpt' => 'Liftgates and limited access are not surprises if you ask early.',
                'cover' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lanebridge documents dock constraints before tender so the rate holds.",
            ],
            [
                'title' => 'How We Score Carriers Beyond Price',
                'excerpt' => 'Authority and insurance are table stakes.',
                'cover' => 'https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lane history, claim ratios, and on-time windows decide who gets the next load.",
            ],
            [
                'title' => 'POD Discipline for Finance Teams',
                'excerpt' => 'Missing proofs delay receivables.',
                'cover' => 'https://images.unsplash.com/photo-1592838064575-70ed626d3a47?auto=format&fit=crop&w=1200&q=80',
                'body' => "We archive PODs on the load file so AP and AR close cleanly.",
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
            ['category' => 'issues', 'title' => 'Carrier no-show at pickup', 'body' => "Escalate to backup carrier list. Update shipper ETA. Log detention risk on the load."],
            ['category' => 'issues', 'title' => 'Rate dispute after delivery', 'body' => "Pull tender confirmation, accessorial notes, and POD. Resolve before invoice aging."],
            ['category' => 'guides', 'title' => 'Shipper checklist before tender', 'body' => "Confirm weight/class. Note dock hours. Share appointment window. Flag hazmat or temp needs."],
            ['category' => 'guides', 'title' => 'From quote to POD', 'body' => "Quote.
Carrier vet.
Tender.
Track.
POD archive.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add shippers.
2. Create a load/job.
3. Schedule pickups.
4. Track carrier products.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: loads, carriers, invoices, scheduling.
Staff: tracking notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Load shows in transit but POD missing', 'body' => "Chase carrier for POD upload. Mark exception on the job until archived."],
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

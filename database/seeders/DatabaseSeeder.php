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
                'phone' => '(612) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cycleguideivf.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coaches@cycleguideivf.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cycleguide IVF Support',
            'company_phone' => '(612) 555-0168',
            'company_email' => 'hello@cycleguideivf.example',
            'whatsapp' => '16125550168',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities metro',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Support Intake Session', 'sku' => 'IVF-INT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Injection Training Session', 'sku' => 'IVF-INJ', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Calendar Coaching Week', 'sku' => 'IVF-CAL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Pharmacy Logistics Session', 'sku' => 'IVF-PHR', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Transfer-Week Planning', 'sku' => 'IVF-TRF', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 200, 'stock_qty' => 999],
            ['name' => 'Injection Practice Kit', 'sku' => 'SUP-INJ', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 70],
            ['name' => 'Sharps Container', 'sku' => 'SUP-SHP', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 100],
            ['name' => 'Partner Education Session', 'sku' => 'IVF-PRT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 130, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Ortiz', 'email' => 'hannah@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '100 S 5th St'],
            ['name' => 'Ben Park', 'email' => 'ben@stpaulwell.com', 'phone' => '(612) 555-3310', 'company' => 'St. Paul Wellness Collaborative', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 Wabasha St N'],
            ['name' => 'Nina Brooks', 'email' => 'ops@bloomingtonivf.org', 'phone' => '(612) 555-3399', 'company' => 'Bloomington Patient Network', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55420', 'address' => '7900 Penn Ave S'],
            ['name' => 'Sam Rivera', 'email' => 'sam.rivera@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale Ave S'],
            ['name' => 'Grace Kim', 'email' => 'grace@twinCitieshr.com', 'phone' => '(612) 555-3177', 'company' => 'Twin Cities HR Benefits', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55402', 'address' => '90 S 7th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake — Hannah Ortiz', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 1, 'title' => 'Injection training — Park', 'service_type' => 'inject', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 440],
            ['customer' => 2, 'title' => 'Calendar coaching — Bloomington', 'service_type' => 'calendar', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Pharmacy logistics — Sam Rivera', 'service_type' => 'pharmacy', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 140, 'final_amount' => 140],
            ['customer' => 4, 'title' => 'Transfer week — Twin Cities HR', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 200, 'final_amount' => 200],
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
                    'notes' => 'Seeded demo job for Cycleguide ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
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
            ['title' => 'Intake — Hannah Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(17, 0),
                'ends_at' => now()->addDays(1)->setTime(18, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Injection training — Ben Park'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inject',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Injection Training Before Stim Starts',
                'excerpt' => 'Practice reduces midnight panic.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cycleguide sessions cover mixing, sites, and sharps so the first real dose is not the first attempt.",
            ],
            [
                'title' => 'Building a Calendar That Mirrors Clinic Orders',
                'excerpt' => 'Support should never rewrite your protocol.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We translate clinic timing into a readable daily plan and stay in our coaching lane.",
            ],
            [
                'title' => 'Pharmacy Delivery Windows Matter',
                'excerpt' => 'Stim starts fail when meds are late.',
                'cover' => 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Logistics coaching helps patients align specialty pharmacy arrivals with start dates.",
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
            ['category' => 'issues', 'title' => 'Medication delivery delayed before stim', 'body' => "1. Contact the specialty pharmacy.
2. Notify your clinic.
3. Log status on the Cycleguide case.
4. Reschedule training if needed."],
            ['category' => 'issues', 'title' => 'Unsure about injection site rotation', 'body' => "Review training notes on your case and book a quick refresh session; do not invent a new protocol."],
            ['category' => 'guides', 'title' => 'Prep for injection training', 'body' => "1. Bring clinic medication list.
2. Have practice supplies ready.
3. Note preferred evening times.
4. Invite a partner if helpful."],
            ['category' => 'guides', 'title' => 'From intake to transfer-week support', 'body' => "Intake.
Training.
Calendar live.
Pharmacy checks.
Transfer-week plan.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a support case.
3. Schedule sessions.
4. Track practice kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Evening training slot conflict', 'body' => "Check overlaps, offer alternate evening, and update the case notes."],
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

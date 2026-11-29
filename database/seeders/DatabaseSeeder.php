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
                'phone' => '(206) 555-0711',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@atlaspinevax.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@atlaspinevax.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0711',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlaspine Travel Vaccines',
            'company_phone' => '(206) 555-0711',
            'company_email' => 'hello@atlaspinevax.example',
            'whatsapp' => '12065550711',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound travelers',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Destination Consult Visit', 'sku' => 'AP-CONS', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Yellow Fever Dose + Cert', 'sku' => 'AP-YF', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Hep A Adult Dose', 'sku' => 'AP-HEPA', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Typhoid Oral / Inject', 'sku' => 'AP-TYPH', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Malaria Counseling Pack', 'sku' => 'AP-MAL', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Titer Panel Draw', 'sku' => 'AP-TIT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Vaccine Cold Pack Kit', 'sku' => 'AP-COLD', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'ICVP Certificate Blank', 'sku' => 'AP-ICVP', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Park', 'email' => 'nina@example.com', 'phone' => '(206) 555-4801', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '500 Union St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@cascadehr.example', 'phone' => '(206) 555-4810', 'company' => 'Cascade HR Co', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '10500 NE 8th St'],
            ['name' => 'Lila Chen', 'email' => 'ops@soundtrek.org', 'phone' => '(253) 555-4899', 'company' => 'Sound Trek Club', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '950 Pacific Ave'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@example.com', 'phone' => '(206) 555-4188', 'company' => null, 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '8201 164th Ave NE'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@pacificlabs.example', 'phone' => '(425) 555-4177', 'company' => 'Pacific Labs', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '220 Kirkland Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Southeast Asia series — Park', 'service_type' => 'hep_typh', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 425],
            ['customer' => 1, 'title' => 'Yellow fever — Cascade HR team', 'service_type' => 'yellow', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 1710],
            ['customer' => 2, 'title' => 'Malaria counseling — Sound Trek', 'service_type' => 'malaria', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 760],
            ['customer' => 3, 'title' => 'Titer panel — Brooks', 'service_type' => 'titer', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Rush clinic — Pacific Labs', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 660, 'final_amount' => 660],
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
                    'notes' => 'Seeded demo job for Atlaspine ERP.',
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
            ['title' => 'Consult — Park Asia trip'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'YF clinic — Cascade HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build Destination Shot Plans',
                'excerpt' => 'Country lists belong on the visit job.',
                'cover' => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Atlaspine attaches CDC-aligned notes and timing so boosters are scheduled before wheels up.",
            ],
            [
                'title' => 'Why Yellow Fever Certificates Need Lot Numbers',
                'excerpt' => 'ICVP audits care about documentation.',
                'cover' => 'https://images.unsplash.com/photo-1581595220892-b073727e9f95?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store lot, site, and clinician on the ERP record with the certificate photo.",
            ],
            [
                'title' => 'Last-Minute Travel Without Guesswork',
                'excerpt' => 'Compressed protocols still need honesty.',
                'cover' => 'https://images.unsplash.com/photo-1612277795421-9bc7706a4a34?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rush clinics prioritize high-impact vaccines and document what cannot finish before departure.",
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
            ['category' => 'issues', 'title' => 'Traveler arrives without destination list', 'body' => "1. Pause dosing.
2. Confirm countries and rural exposure.
3. Build protocol.
4. Log on visit job."],
            ['category' => 'issues', 'title' => 'Yellow fever vial count mismatch', 'body' => "Recount cold box, check open appointments still holding doses, adjust after count."],
            ['category' => 'guides', 'title' => 'First travel vaccine visit checklist', 'body' => "1. Itinerary dates.
2. Prior vaccine records.
3. Pregnancy/allergy notes.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From consult to certificate', 'body' => "Consult.
Order vials.
Administer.
Document lot.
Schedule boosters.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create vaccine jobs.
3. Schedule visits.
4. Track vials and certificates.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: clinic-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Cold pack stock shows zero', 'body' => "Check open jobs still holding kits. Release on completed visits. Adjust after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

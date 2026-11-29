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
                'phone' => '(919) 555-0262',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@unitkeepmgmt.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0262',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'leasing@unitkeepmgmt.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Unitkeep Management',
            'company_phone' => '(919) 555-0262',
            'company_email' => 'hello@unitkeepmgmt.example',
            'whatsapp' => '19195550262',
            'service_area' => 'Raleigh, Durham, Cary & Triangle metros',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Service Mgmt — Per Unit', 'sku' => 'PM-FULL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Leasing Placement Fee', 'sku' => 'PM-LEASE', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Work-Order Coordination', 'sku' => 'PM-WO', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Owner Packet Setup', 'sku' => 'PM-OWN', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Turnover Make-Ready', 'sku' => 'PM-TURN', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'HOA Liaison Retainer', 'sku' => 'PM-HOA', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Filter & Supply Pack', 'sku' => 'SUP-FILT', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Lockbox / Key Kit', 'sku' => 'SUP-KEY', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 24],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@example.com', 'phone' => '(919) 555-3501', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '4800 Six Forks Rd'],
            ['name' => 'Marcus Chen', 'email' => 'marcus@triinvest.example', 'phone' => '(919) 555-3510', 'company' => 'Triangle Invest LLC', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '300 W Main'],
            ['name' => 'Ava Brooks', 'email' => 'ops@caryowners.org', 'phone' => '(919) 555-3599', 'company' => 'Cary Owner Collective', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '1225 NW Maynard'],
            ['name' => 'Jordan Hale', 'email' => 'jordan.hale@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '200 S Salisbury'],
            ['name' => 'Nina Patel', 'email' => 'nina@wakefieldsfr.example', 'phone' => '(919) 555-3177', 'company' => 'Wakefield SFR Trust', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27614', 'address' => '11000 Falls of Neuse'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Leasing placement — Lena Ortiz unit', 'service_type' => 'leasing', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 850],
            ['customer' => 1, 'title' => 'Full-service onboarding — Triangle Invest', 'service_type' => 'full', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 3000],
            ['customer' => 2, 'title' => 'Owner packet setup — Cary Collective', 'service_type' => 'owner', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1440],
            ['customer' => 3, 'title' => 'Turnover prep — Jordan Hale', 'service_type' => 'turnover', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Work-order block — Wakefield SFR', 'service_type' => 'workorder', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 390, 'final_amount' => 390],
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
                    'notes' => 'Seeded demo job for Unitkeep ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Leasing showing — Lena Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'showing',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Owner review — Triangle Invest'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'owner',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Work Orders Residents Can Track',
                'excerpt' => 'Silence creates angry portals.',
                'cover' => 'https://images.unsplash.com/photo-1560448204-e02f11c3be61?auto=format&fit=crop&w=1200&q=80',
                'body' => "Unitkeep logs vendor ETAs on the ticket so Triangle residents know when someone is coming.",
            ],
            [
                'title' => 'Owner Packets Without Spreadsheet Nightmares',
                'excerpt' => 'Rent and repairs belong in one monthly view.',
                'cover' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Statements pull from the same ERP jobs leasing and maintenance already use.",
            ],
            [
                'title' => 'Turnovers That Hit Lease-Up Dates',
                'excerpt' => 'Vacancy days are owner days.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Make-ready punch lists schedule cleaners and paint before marketing goes live.",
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
            ['category' => 'issues', 'title' => 'Resident says AC out after hours', 'body' => "1. Confirm emergency vs next-day.
2. Dispatch on-call vendor.
3. Log ETA on the work order.
4. Notify owner if spend may exceed approval."],
            ['category' => 'issues', 'title' => 'Applicant stalled mid-screening', 'body' => "Check missing docs, request via WhatsApp, and hold the unit soft-reserve with a deadline."],
            ['category' => 'guides', 'title' => 'First week under Unitkeep management', 'body' => "1. Confirm owner approvals.
2. Inventory keys and filters.
3. Introduce residents to the ticket channel.
4. Set statement day."],
            ['category' => 'guides', 'title' => 'From notice to leased unit', 'body' => "Notice.
Make-ready.
Marketing.
Showings.
Screening.
Lease.
Move-in."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add owners/residents.
2. Create unit/work-order jobs.
3. Schedule showings and vendor visits.
4. Track filters and key kits.
5. Invoice management fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: units, inventory, invoices, scheduling.
Staff: leasing and work-order updates."],
            ['category' => 'troubleshoot', 'title' => 'Unit shows vacant but lease is active', 'body' => "Close the placement job, update unit status, and clear stale marketing flags."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}

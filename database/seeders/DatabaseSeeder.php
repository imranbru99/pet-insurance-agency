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
                'phone' => '(919) 555-0163',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@coverpawagency.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0163',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisors@coverpawagency.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0163',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Coverpaw Insurance Agency',
            'company_phone' => '(919) 555-0163',
            'company_email' => 'hello@coverpawagency.example',
            'whatsapp' => '19195550163',
            'service_area' => 'Raleigh, Durham, Cary & Triangle remote consults',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Plan Comparison Consult', 'sku' => 'INS-COMP', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Enrollment Assistance', 'sku' => 'INS-ENR', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Claims Coaching Session', 'sku' => 'INS-CLM', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Renewal Review', 'sku' => 'INS-REN', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Employer Education Hour', 'sku' => 'INS-HR', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Policy Binder Pack', 'sku' => 'SUP-BIND', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 100],
            ['name' => 'Claims Checklist Kit', 'sku' => 'SUP-CHK', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 200],
            ['name' => 'Multi-Pet Review Add-On', 'sku' => 'INS-MULTI', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 40, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Wells', 'email' => 'dana@example.com', 'phone' => '(919) 555-3301', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '200 W Morgan St'],
            ['name' => 'Marcus Li', 'email' => 'marcus@trianglestaff.com', 'phone' => '(919) 555-3310', 'company' => 'Triangle Staff Co', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '300 E Main St'],
            ['name' => 'Priya Patel', 'email' => 'ops@carypetparents.org', 'phone' => '(919) 555-3399', 'company' => 'Cary Pet Parents Club', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '100 Walnut St'],
            ['name' => 'Evan Brooks', 'email' => 'evan.brooks@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '4200 Six Forks Rd'],
            ['name' => 'Grace Kim', 'email' => 'grace@oakcityhr.com', 'phone' => '(919) 555-3177', 'company' => 'Oak City HR', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27603', 'address' => '500 Fayetteville St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Plan compare — Dana two dogs', 'service_type' => 'compare', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Enrollment — new puppy', 'service_type' => 'enroll', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 2, 'title' => 'Claims coaching — ER invoice', 'service_type' => 'claims', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 65],
            ['customer' => 3, 'title' => 'Renewal review — senior cat', 'service_type' => 'renewal', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 55, 'final_amount' => 55],
            ['customer' => 4, 'title' => 'Employer education — Oak City HR', 'service_type' => 'employer', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 250, 'final_amount' => 250],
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
                    'notes' => 'Seeded demo job for Coverpaw ERP.',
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
            ['title' => 'Consult — Dana Wells'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Claims coaching — Evan Brooks'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'claims',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Deductibles vs Reimbursement — What Actually Matters',
                'excerpt' => 'The cheapest premium can be the most expensive surprise.',
                'cover' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Coverpaw walks clients through annual out-of-pocket math before enrollment.",
            ],
            [
                'title' => 'Waiting Periods Explained Without Panic',
                'excerpt' => 'Illness waits are not fine print trivia.',
                'cover' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We timeline waiting periods against adoption and surgery plans.",
            ],
            [
                'title' => 'How to Package a Cleaner Pet Insurance Claim',
                'excerpt' => 'Invoices and records beat angry emails.',
                'cover' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80',
                'body' => "Claims coaching checklists reduce carrier back-and-forth.",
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
            ['category' => 'issues', 'title' => 'Claim denied for incomplete records', 'body' => "1. Gather itemized invoices.
2. Request medical notes from the clinic.
3. Resubmit with the coaching checklist.
4. Log the appeal on the case."],
            ['category' => 'issues', 'title' => 'Premium jumped at renewal', 'body' => "Schedule a renewal review, compare alternatives, and document coverage gaps before switching."],
            ['category' => 'guides', 'title' => 'Prep for a plan comparison consult', 'body' => "1. List pets and ages.
2. Note pre-existing conditions.
3. Bring recent vet spend.
4. Decide annual budget comfort."],
            ['category' => 'guides', 'title' => 'From consult to active policy', 'body' => "Consult.
Quote compare.
Enroll.
Waiting period calendar.
Claims coaching intro.
Renewal reminder set."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a policy/case job.
3. Schedule consults.
4. Track checklist kits.
5. Invoice advisory fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Renewal reminder missing for active policy', 'body' => "Check the case status, set the renewal appointment, and confirm client email on the record."],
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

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
                'phone' => '(828) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pinefoldcamp.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'hosts@pinefoldcamp.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pinefold Campground',
            'company_phone' => '(828) 555-0611',
            'company_email' => 'hello@pinefoldcamp.example',
            'whatsapp' => '18285550611',
            'service_area' => 'Asheville, Black Mountain, Weaverville & Blue Ridge foothills',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'RV Full Hookup Night', 'sku' => 'CG-RV', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 58, 'stock_qty' => 999],
            ['name' => 'Tent Site Night', 'sku' => 'CG-TENT', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 999],
            ['name' => 'Group Site Weekend', 'sku' => 'CG-GRP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Firewood Bundle', 'sku' => 'SUP-WOOD', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 9, 'stock_qty' => 80],
            ['name' => 'Ice Bag 10lb', 'sku' => 'SUP-ICE', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 5, 'stock_qty' => 60],
            ['name' => 'Laundry Token Pack', 'sku' => 'EQ-LAUN', 'category' => 'equipment', 'unit_cost' => 3, 'unit_price' => 8, 'stock_qty' => 100],
            ['name' => 'Day-Use Trail Pass', 'sku' => 'CG-DAY', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Extra Vehicle Pass', 'sku' => 'CG-CAR', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 10, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Haley Brooks', 'email' => 'haley@example.com', 'phone' => '(828) 555-7101', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '100 Battery Park Ave'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@blueridgeclubs.example', 'phone' => '(828) 555-7110', 'company' => 'Blue Ridge Clubs', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '200 W State St'],
            ['name' => 'Priya Nair', 'email' => 'ops@weavervilletrails.org', 'phone' => '(828) 555-7199', 'company' => 'Weaverville Trails Co', 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '30 N Main St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(828) 555-7188', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28805', 'address' => '500 Tunnel Rd'],
            ['name' => 'Elena Soto', 'email' => 'elena@foothillreunions.example', 'phone' => '(828) 555-7177', 'company' => 'Foothill Reunions', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28804', 'address' => '12 Merrimon Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'RV pad weekend — Brooks family', 'service_type' => 'rv', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 116],
            ['customer' => 1, 'title' => 'Tent loop — Blue Ridge Clubs', 'service_type' => 'tent', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 128],
            ['customer' => 2, 'title' => 'Group site — Weaverville Trails', 'service_type' => 'group', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Firewood + ice desk — Reed', 'service_type' => 'firewood', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 23, 'final_amount' => 20],
            ['customer' => 4, 'title' => 'Trail day add-ons — Foothill Reunions', 'service_type' => 'trail', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Pinefold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Check-in — Haley Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'checkin',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Site walkthrough — Blue Ridge Clubs'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Match RV Length to Pad Amps',
                'excerpt' => 'Adapters are not a surprise at dusk.',
                'cover' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pinefold stores pad specs on every reservation so Asheville arrivals stay calm.",
            ],
            [
                'title' => 'Quiet Hours That Guests Actually Keep',
                'excerpt' => 'Notes beat vague signs.',
                'cover' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log quiet windows on the guest record and train hosts to enforce kindly.",
            ],
            [
                'title' => 'Bathhouse Stock Belongs on the Same Board as Sites',
                'excerpt' => 'Out of paper towels ruins a weekend.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Supply counts feed the ERP so closets refill before peak check-in.",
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
            ['category' => 'issues', 'title' => 'Guest arrives with longer rig than booked', 'body' => "1. Check pad length map.
2. Offer alternate pad if open.
3. Update reservation notes.
4. Adjust invoice if amp upgrade needed."],
            ['category' => 'issues', 'title' => 'Bathhouse out of hot water after rush', 'body' => "Log peak window, check heater status, and stage temporary shower tokens for affected loops."],
            ['category' => 'guides', 'title' => 'Prep checklist for RV check-in', 'body' => "1. Confirm pad number.
2. Note pet count.
3. Bring surge protector.
4. Ask about fire restrictions."],
            ['category' => 'guides', 'title' => 'From inquiry to first night invoice', 'body' => "Quote.
Reserve.
Deposit.
Check-in.
Add-ons.
Invoice.
Checkout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create reservations.
3. Schedule check-ins.
4. Track firewood and ice.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: reservations, inventory, invoices, scheduling.
Staff: check-in notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Occupancy count disagrees with site map', 'body' => "Reconcile reserved vs vacant in Projects, mark hold pads, and recount tent loops."],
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

<?php

namespace Database\Seeders;

use App\Models\{Category, Client, Material, Order, Payment, Product, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Staff (password for everyone: "password")
        $staff = fn ($name, $email, $role) => User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => $role, 'capacity' => 3]);
        $staff('Admin User', 'admin@apex.test', 'admin');
        $sales = $staff('Sales User', 'sales@apex.test', 'sales');
        $accountant = $staff('Accountant User', 'accountant@apex.test', 'accountant');
        $designers = [$staff('Designer User', 'designer@apex.test', 'designer'), $staff('Sarah Akello', 'sarah@apex.test', 'designer')];
        $craftsmen = [$staff('Craftsman User', 'craftsman@apex.test', 'craftsman'), $staff('John Mukasa', 'john@apex.test', 'craftsman'), $staff('Grace Nambi', 'grace@apex.test', 'craftsman')];

        // Materials, categories, products
        $oak = Material::create(['name' => 'Oak timber', 'unit' => 'm3', 'stock' => 200, 'reorder_level' => 20]);
        $mahogany = Material::create(['name' => 'Mahogany timber', 'unit' => 'm3', 'stock' => 200, 'reorder_level' => 20]);
        $fabric = Material::create(['name' => 'Upholstery fabric', 'unit' => 'm', 'stock' => 200, 'reorder_level' => 30]);
        $steel = Material::create(['name' => 'Steel sheet', 'unit' => 'kg', 'stock' => 400, 'reorder_level' => 50]);

        $desks = Category::create(['name' => 'Office desks']);
        $seating = Category::create(['name' => 'Seating']);
        $storage = Category::create(['name' => 'Storage']);
        $products = collect([
            ['Executive desk', $desks, $oak, 1200, 0.8],
            ['Conference table', $desks, $mahogany, 2800, 1.5],
            ['Ergonomic chair', $seating, $fabric, 350, 2],
            ['Filing cabinet', $storage, $steel, 480, 12],
            ['Reception counter', $desks, $oak, 3500, 2],
        ])->map(fn ($p) => Product::create(['name' => $p[0], 'category_id' => $p[1]->id, 'material_id' => $p[2]->id, 'price' => $p[3], 'material_per_unit' => $p[4]]))
            ->each->load('material');

        // 10 customers: [company, contact, stage, share paid, months ago]
        $customers = [
            ['Kampala Finance Ltd', 'Peter Okello', 'Delivered', 1, 5],
            ['Pearl Hotels & Resorts', 'Amina Nakato', 'Delivered', 1, 4],
            ['Nile Law Chambers', 'David Ssemwogerere', 'Ready for Delivery', 1, 3],
            ['Savannah Tech Hub', 'Ruth Atim', 'Quality Check', 0.5, 2],
            ['Lakeview School', 'Moses Kiiza', 'In Production', 0.3, 2],
            ['Crested Insurance', 'Esther Namutebi', 'In Production', 0, 1],
            ['Equator Logistics', 'Brian Mugisha', 'Design Approved', 0.4, 1],
            ['Rwenzori Medical Centre', 'Dr. Joan Tumusiime', 'Pending Design', 0, 0],
            ['Victoria Co-working', 'Samuel Opio', 'Ready for Delivery', 0, 0],
            ['Buganda Hospitality Group', 'Florence Nabirye', 'Delivered', 0.7, 0],
        ];

        foreach ($customers as $i => [$company, $contact, $status, $paidShare, $monthsAgo]) {
            $slug = str($company)->slug();
            $login = $i === 0 ? User::create(['name' => $contact, 'email' => 'client@apex.test', 'password' => 'password', 'role' => 'client']) : null;
            $client = Client::create([
                'user_id' => $login?->id, 'name' => $contact, 'company' => $company,
                'email' => $i === 0 ? 'client@apex.test' : "$slug@example.com",
                'phone' => '07'.(10000000 + $i * 1234567), 'address' => 'Plot '.(10 + $i).', Kampala Road, Kampala',
            ]);

            $product = $products[$i % $products->count()];
            $qty = 1 + ($i * 3) % 5;
            $created = now()->subMonthsNoOverflow($monthsAgo)->subDays($monthsAgo ? $i : 0)->setTime(10, 0);

            $order = Order::create([
                'client_id' => $client->id, 'product_id' => $product->id, 'created_by' => $sales->id,
                'craftsman_id' => $craftsmen[$i % 3]->id, 'designer_id' => $designers[$i % 2]->id,
                'quantity' => $qty, 'total' => $product->price * $qty, 'status' => $status,
                'specifications' => "Finish: walnut stain. Branding: {$company} logo on front panel. Delivery to client premises.",
                'start_date' => $created->copy()->addDays(3)->toDateString(), 'due_date' => $created->copy()->addDays(21)->toDateString(),
                'created_at' => $created, 'updated_at' => $created,
            ]);
            $order->update(['order_number' => 'ORD-'.str_pad($order->id, 5, '0', STR_PAD_LEFT)]);
            $product->material->decrement('stock', $product->material_per_unit * $qty);
            $order->revisions()->create(['user_id' => $designers[$i % 2]->id, 'note' => 'Initial concept drawing shared with client.', 'created_at' => $created]);

            $invoice = $order->invoice()->create([
                'number' => 'INV-'.str_pad($order->id, 5, '0', STR_PAD_LEFT), 'amount' => $order->total,
                'due_date' => $created->copy()->addDays(30)->toDateString(), 'created_at' => $created, 'updated_at' => $created,
            ]);

            // Fully paid = deposit + final payment; partial = one deposit; unpaid = none
            $payments = match (true) {
                $paidShare >= 1 => [[0.5, 'bank', 2], [0.5, 'mobile_money', 14]],
                $paidShare > 0 => [[$paidShare, 'cash', 2]],
                default => [],
            };
            foreach ($payments as $n => [$share, $method, $days]) {
                $invoice->payments()->create([
                    'recorded_by' => $accountant->id, 'amount' => round($order->total * $share, 2), 'method' => $method,
                    'reference' => strtoupper(substr($method, 0, 3)).'-'.(1000 + $i * 10 + $n),
                    'paid_at' => $created->copy()->addDays($days)->min(now())->toDateString(),
                ]);
            }
        }
    }
}

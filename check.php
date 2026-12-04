<?php
// Audit what's in the database before wiping
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\PasabuySession;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\PurchaseTransaction;

echo "=== USERS ===\n";
foreach (User::all() as $u) {
    echo "  id:{$u->id} {$u->username} ({$u->role})\n";
}

echo "\n=== SESSIONS ===\n";
foreach (PasabuySession::orderBy('id')->get() as $s) {
    echo "  id:{$s->id} '{$s->title}' status:{$s->status} products:{$s->products()->count()}\n";
}

echo "\n=== PRODUCTS (all) ===\n";
foreach (Product::orderBy('id')->get() as $p) {
    echo "  id:{$p->id} session:{$p->pasabuy_session_id} '{$p->display_name}' orig:{$p->original_price} pasabuy:{$p->pasabuy_price}\n";
}

echo "\n=== CARTS & ITEMS ===\n";
foreach (Cart::with(['user','items.product'])->get() as $c) {
    echo "  cart:{$c->id} user:{$c->user->username} session:{$c->pasabuy_session_id}\n";
    foreach ($c->items as $i) {
        echo "    item:{$i->id} {$i->product->display_name} x{$i->quantity}\n";
    }
}

echo "\n=== TRANSACTIONS ===\n";
foreach (PurchaseTransaction::with('product')->orderBy('id')->get() as $t) {
    echo "  tx:{$t->id} session:{$t->pasabuy_session_id} {$t->product->display_name} qty:{$t->quantity_purchased} cost:{$t->total_purchase_cost}\n";
}

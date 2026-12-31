<?php

namespace app\service\Cart;

use app\model\Order;
use app\model\OrderItem;
use app\service\AuthService\AuthService;
use app\strategy\CartStrategy\AccountCartStrategy;
use app\strategy\CartStrategy\GuestCartStrategy;
use app\strategy\CartStrategy\ICartStrategy;
use Illuminate\Support\Collection;

class CartService
{
    private ICartStrategy $strategy;


    public function __construct()
    {
        $this->strategy = AuthService::accountId()
            ? new AccountCartStrategy()
            : new GuestCartStrategy();

    }

    public function deleteProduct(array $req)
    {
        $this->strategy->deleteProduct($req);
    }


    public
    function getCart(int $account_id = null)
    {
        return $this->strategy->getCart($account_id);
    }

    public
    function getProductsInCart(int $account_id = null): Collection
    {
        return $this->strategy->getProductsInCart($account_id);
    }

    public
    function submit()
    {
        $orderId = Order::create()->id;
        $cart    = $this->getCart(AuthService::accountId());
        foreach ($cart as $product_1s_id => $orderitems) {
            foreach ($orderitems as $orderitem) {
                OrderItem::whereIn('id', [$orderitem['id']])
                    ->update(['order_id' => $orderId]);
            }
        }
    }

    public
    function mergeCart($account_id): void
    {
        $guest_items = $_SESSION['cart_items'] ?? [];
        if (!$guest_items) return;
        foreach ($guest_items as $product_id => $units) {
            foreach ($units as $unit_id => $count) {
                $this->incrementGuestToAccountCart($account_id, $product_id, $unit_id, $count);
            }
        }
        session()->forget('cart_items');
    }

    private function incrementGuestToAccountCart($account_id, $product_id, $unit_id, $count): void
    {
        $affected = OrderItem::where([
            'product_1s_id' => $product_id,
            'unit_id' => $unit_id,
            'account_id' => $account_id,
        ])->increment('count', $count);

        if ($affected === 0) {
            $orderItem = OrderItem::create([
                'product_1s_id' => $product_id,
                'unit_id' => $unit_id,
                'count' => $count,
                'account_id' => $account_id,
            ]);
        }
    }

    public
    function updateOrCreate(array $validated): void
    {
        $this->strategy->updateOrCreate($validated);
    }

    public
    static function cartCount(): int
    {
        $self = new self();
        return $self->strategy->cartCount();
    }

    public
    static function getCartFieldValue(): array
    {
        $user  = AuthService::getUser();
        $field = $user ? 'account_id' : 'vitex_guest_id';
        $value = AuthService::accountId() ?? $_COOKIE['vitex_guest_id'];
        return [$field, $value];
    }

}
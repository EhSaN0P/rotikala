<?php
$info = \classes\Cart::getAllItemsInCart($_SESSION['user_id'])
?>

<button
    aria-controls="user-basket-drawer-navigation"
    class="relative"
    data-drawer-show="user-basket-drawer-navigation"
    data-drawer-target="user-basket-drawer-navigation"
    type="button"
>
                    <span class="cursor-pointer">
                      <svg class="h-6 w-6">
                        <use xlink:href="#cart" />
                      </svg>
                    </span>
                    <span
                        class="absolute -right-2.5 -top-2.5 flex h-5 w-5 cursor-pointer items-center justify-center rounded-full bg-primary-btn text-sm font-bold text-white"
                    >
                       <?php
                       echo count($info["cart_more_info"]);
                       ?>
                    </span>
</button>

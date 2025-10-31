
<!--attr-->
<div class="py-6" id="specs">
    <div class="relative mb-16 w-fit text-xl font-medium">
        مشخصات
        <span class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"></span>
    </div>

    <div class="mb-6 max-h-[500px] overflow-hidden md:mb-10" id="specsContainer">
        <ul class="space-y-6 text-sm">
            <?php
            if (empty($_SESSION["attrData"])) {
                echo "
                <li class='grid grid-cols-3 gap-x-2 lg:grid-cols-5'>
                    <div class='col-span-1 text-text/60'>ویژگی</div>
                    <div class='col-span-2 border-b pb-4 text-text/90 lg:col-span-4'>
                        <ul class='space-y-4'>
                            <li>بدون ویژگی</li>
                        </ul>
                    </div>
                </li>";
            } else {
                foreach ($_SESSION["attrData"] as $key => $val) {
                    echo "
                    <li class='grid grid-cols-3 gap-x-2 lg:grid-cols-5'>
                        <div class='col-span-1 text-text/60'>$key</div>
                        <div class='col-span-2 border-b pb-4 text-text/90 lg:col-span-4'>
                            <ul class='space-y-4'>
                                <li>$val</li>
                            </ul>
                        </div>
                    </li>";
                }
            }
            ?>
        </ul>
    </div>

    <div class="flex justify-center">
        <button class="btn-secondary-nobg hidden md:flex" id="toggleSpecsButton">
            مشاهده بیشتر
            <svg class="h-5 w-5"><use xlink:href="#chevron-left" /></svg>
        </button>
        <button
            id="specsButtonMobile"
            class="btn-secondary-nobg md:hidden"
            aria-controls="mobile-spec-drawer-navigation"
            data-drawer-show="mobile-spec-drawer-navigation"
            data-drawer-placement="bottom"
            data-drawer-target="mobile-spec-drawer-navigation"
            type="button"
        >
            مشاهده بیشتر
            <svg class="h-5 w-5"><use xlink:href="#chevron-left" /></svg>
        </button>
    </div>
</div>
<!--attr-->
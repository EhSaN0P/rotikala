<div
    aria-labelledby="shop-sort-drawer-navigation-label"
    class="fixed bottom-0 left-0 right-0 z-40 h-auto w-full translate-y-full rounded-t-3xl bg-muted transition-transform duration-300"
    id="shop-sort-drawer-navigation"
    tabindex="-1"
>
    <div
        class="flex items-center justify-between gap-x-4 border-b p-4 pb-5"
    >
        <h5 class="text-lg text-text/90">مرتب سازی بر اساس</h5>
        <button
            aria-controls="user-account-drawer-navigation"
            class="inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-text/90 hover:bg-zinc-100 hover:text-gray-900 dark:hover:bg-black dark:hover:text-white"
            data-drawer-hide="shop-sort-drawer-navigation"
            type="button"
        >
            <svg class="h-5 w-5">
                <use xlink:href="#close" />
            </svg>

            <span class="sr-only">Close menu</span>
        </button>
    </div>

    <div class="main-scroll h-full space-y-2 divide-y overflow-y-auto p-4 mobile-sort-drawer">
        <fieldset class="flex flex-col space-y-2">
            <legend class="sr-only">Sort</legend>

            <div>
                <input
                    class="peer hidden "
                    id="sort-new"
                    name="sort"
                    type="radio"
                    value="1"
                />

                <label
                    class=" relative block w-full cursor-pointer rounded-lg border p-4 shadow-base peer-checked:border-emerald-500 peer-checked:dark:border-emerald-400"
                    for="sort-new"
                >
                    <p class="text-center text-text/90">جدید ترین</p>
                </label>
            </div>
            <div>
                <input
                    class="peer hidden"
                    id="sort-sale"
                    name="sort"
                    type="radio"
                    value="2"
                />

                <label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 shadow-base peer-checked:border-emerald-500 peer-checked:dark:border-emerald-400"
                    for="sort-sale"
                >
                    <p class="text-center text-text/90">پرفروش ترین</p>
                </label>
            </div>
            <div>
                <input
                    class="peer hidden"
                    id="sort-expensive"
                    name="sort"
                    type="radio"
                    value="3"
                />

                <label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 shadow-base peer-checked:border-emerald-500 peer-checked:dark:border-emerald-400"
                    for="sort-expensive"
                >
                    <p class="text-center text-text/90">گران ترین</p>
                </label>
            </div>
            <div>
                <input
                    class="peer hidden"
                    id="sort-chip"
                    name="sort"
                    type="radio"
                    value="4"
                />

                <label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 shadow-base peer-checked:border-emerald-500 peer-checked:dark:border-emerald-400"
                    for="sort-chip"
                >
                    <p class="text-center text-text/90">ارزان ترین</p>
                </label>
            </div>
        </fieldset>
    </div>
</div>

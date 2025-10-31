<!--description-->
<div class="py-6" id="description">
    <div class="relative mb-16 w-fit text-xl font-medium">
        معرفی
        <span
            class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"
        >
                  </span>
    </div>
    <div
        class="mb-6 max-h-[500px] overflow-hidden md:mb-10"
        id="descriptionContainer"
    >
        <div
            class="space-y-4 text-sm leading-loose text-text/90 lg:text-base"
        >
            <?= $_SESSION["baseData"]["description"] ?>

        </div>
    </div>
    <div class="flex justify-center">
        <button
            class="btn-secondary-nobg hidden md:flex"
            id="toggleDescriptionButton"
        >
            مشاهده بیشتر
            <svg class="h-5 w-5">
                <use xlink:href="#chevron-left" />
            </svg>
        </button>
        <button
            id="descriptionButtonMobile"
            aria-controls="mobile-description-drawer-navigation"
            data-drawer-show="mobile-description-drawer-navigation"
            data-drawer-placement="bottom"
            data-drawer-target="mobile-description-drawer-navigation"
            type="button"
            class="btn-secondary-nobg md:hidden"
        >
            مشاهده بیشتر
            <svg class="h-5 w-5">
                <use xlink:href="#chevron-left" />
            </svg>
        </button>
    </div>
</div>
<!--description-->
<?php
use classes\Category;

Category::connect();

// مرحله ۱: دسته‌های ریشه‌ای
$parents = \classes\Category::getCategoryByParentId(0);

foreach ($parents as $parent) {
    $parentName = htmlspecialchars($parent['name'], ENT_QUOTES, 'UTF-8');
    $parentId = $parent['id'];

    echo '<li class="relative bg-muted border-b" data-accordion-item>';
    echo '  <div class="w-full px-4 py-3 text-right cursor-pointer" data-accordion-button>';
    echo '      <div class="flex items-center justify-between gap-2 text-sm md:text-base">';
    echo "          <span>{$parentName}</span>";
    echo '          <div class="min-w-fit">';
    echo '              <svg data-accordion-chevron class="h-5 w-5 duration-300"><use xlink:href="#chevron-left"></use></svg>';
    echo '          </div>';
    echo '      </div>';
    echo '  </div>';

    echo '  <div class="relative max-h-0 overflow-hidden transition-all duration-300 mr-6 pb-2" data-accordion-content>';
    echo '      <ul class="pt-2">';

    // لینک "همه"
    echo '          <li>';
    echo "              <a class=\"flex w-full items-center justify-between rounded-lg py-3 text-sm\" href=\"./shop.php?cat={$parentId}\">";
    echo '                  <span class="flex items-center gap-x-2">';
    echo '                      <span class="line-clamp-1">همه</span>';
    echo '                      <svg class="h-5 w-5"><use xlink:href="#chevron-left"/></svg>';
    echo '                  </span>';
    echo '              </a>';
    echo '          </li>';

    // مرحله ۲: زیر‌دسته‌ها
    $children = \classes\Category::getCategoryByParentId($parentId);
    foreach ($children as $child) {
        $childName = htmlspecialchars($child['name'], ENT_QUOTES, 'UTF-8');
        $childId = $child['id'];

        echo '<li class="relative" data-accordion-item>';
        echo '  <div class="w-full py-3 text-right cursor-pointer" data-accordion-button>';
        echo '      <div class="flex items-center justify-between gap-2 text-sm md:text-base">';
        echo "          <span>{$childName}</span>";
        echo '          <div class="min-w-fit">';
        echo '              <svg data-accordion-chevron class="h-5 w-5 duration-300"><use xlink:href="#chevron-left"></use></svg>';
        echo '          </div>';
        echo '      </div>';
        echo '  </div>';

        echo '  <div class="relative max-h-0 overflow-hidden transition-all duration-300 mr-4 pb-2" data-accordion-content>';
        echo '      <ul class="pt-2">';

        // لینک "همه"
        echo '          <li>';
        echo "              <a class=\"flex w-full items-center justify-between rounded-lg py-3 text-sm\" href=\"./shop.php?cat={$childId}\">";
        echo '                  <span class="flex items-center gap-x-2">';
        echo '                      <span class="line-clamp-1">همه</span>';
        echo '                      <svg class="h-5 w-5"><use xlink:href="#chevron-left"/></svg>';
        echo '                  </span>';
        echo '              </a>';
        echo '          </li>';

        // مرحله ۳: زیر‌زیر‌دسته‌ها
        $subChildren = \classes\Category::getCategoryByParentId($childId);
        foreach ($subChildren as $sub) {
            $subName = htmlspecialchars($sub['name'], ENT_QUOTES, 'UTF-8');
            $subId = $sub['id'];
            echo '      <li>';
            echo "          <a class=\"flex w-full items-center justify-between rounded-lg py-3 text-sm\" href=\"./shop.php?cat={$subId}\">";
            echo '              <span class="flex items-center gap-x-2">';
            echo "                  <span class=\"line-clamp-1\">{$subName}</span>";
            echo '                  <svg class="h-5 w-5"><use xlink:href="#chevron-left"/></svg>';
            echo '              </span>';
            echo '          </a>';
            echo '      </li>';
        }

        echo '      </ul>';
        echo '  </div>';
        echo '</li>';
    }

    echo '      </ul>';
    echo '  </div>';
    echo '</li>';
}

Category::disconnect();
?>
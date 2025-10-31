$(()=>{
    let sort = 1;
    let min_price = $("#shop-price-slider-min").text().replace(/,/g, "");
    let max_price = $("#shop-price-slider-max").text().replace(/,/g, "");
    let category = 0
    let key_word = false
    let current_page


    let  filter_box_backup = $("#filter_box").html()

    getAllFilterParams()
    getSortParam()
    getCurrentPageNumber()
    sendingAjaxRequest(sort,min_price,max_price,category,key_word,current_page)


    $("#submit-filter").on("click",()=>{

        getAllFilterParams()
        getSortParam()
        getCurrentPageNumber()

        sendingAjaxRequest(sort,min_price,max_price,category,key_word,current_page)

    })



    $(".sort-button").on("click",(e)=>{

        $(".sort-button-active").removeClass("sort-button-active")
        let sort_id = e.target.getAttribute("data-sort")
        $(e.target).addClass("sort-button-active");

        getAllFilterParams()
        getSortParam()
        getCurrentPageNumber()

        sendingAjaxRequest(sort,min_price,max_price,category,key_word,current_page)


    })


    $(".cat-select").on("click", (e) => {
        $(".cat-select-active").removeClass("cat-select-active");
        $(e.currentTarget).addClass("cat-select-active");
    });


    $("#remove_filters").on("click", (e) => {

    location.reload()


    });





    function getAllFilterParams() {
        key_word = $("#product_search").val() || "empty";
        min_price = $("#shop-price-slider-min").text().replace(/,/g, "");
        max_price = $("#shop-price-slider-max").text().replace(/,/g, "");

        let activeCat = $(".cat-select-active").attr("data-cat-id");
        category = activeCat ? activeCat : 0;

    }


    function getSortParam() {
         sort = $(".sort-button-active").attr("data-sort");

    }


    function getCurrentPageNumber() {
         current_page = $(".pagination-button-active").length
            ? Number($(".pagination-button-active").text().trim())
            : 1;

    }




    function sendingAjaxRequest(sort,minP,maxP,category,searchKey,currentPage) {
        $.post("../features/ajax_request_handler.php",{
            sort : sort,
            minP:minP,
            maxP:maxP,
            category:category,
            searchKey:searchKey,
            currentPage:currentPage
        },(response)=>{
            $("#products-con").html(response)



            let respTotal_items = Number($("#total_items").val())
            let current_page_const = Number($("#current_page_const").val())
            let respLimit = Number($("#limit").val())

            renderPagination(respTotal_items,respLimit,current_page_const)

        })

    }







    function renderPagination(totalItems, limit, currentPage) {
        const totalPages = Math.ceil(totalItems / limit);
        const $container = $("#pagination-container");
        $container.html(""); // پاک کردن قبلی

        // جلوگیری از نمایش در صورتی که فقط یک صفحه وجود دارد
        if (totalPages <= 1) {
            $(".prev-btn-pg, .next-btn-pg").addClass("opacity-50 pointer-events-none");
            return;
        }

        // فعال/غیرفعال کردن دکمه قبلی و بعدی
        if (currentPage === 1) {
            $(".prev-btn-pg").addClass("opacity-50 pointer-events-none");
        } else {
            $(".prev-btn-pg").removeClass("opacity-50 pointer-events-none");
        }

        if (currentPage === totalPages) {
            $(".next-btn-pg").addClass("opacity-50 pointer-events-none");
        } else {
            $(".next-btn-pg").removeClass("opacity-50 pointer-events-none");
        }

        // ساخت دکمه‌های صفحه‌ها
        for (let i = 1; i <= totalPages; i++) {
            const $btn = $("<a>")
                .addClass("pagination-button")
                .text(i)
                .attr("href", "#")
                .on("click", function (e) {
                    e.preventDefault();

                    current_page = Number($(e.target).text())
                    $(".pagination-button-active").removeClass("pagination-button-active")
                    $(e.target).addClass("pagination-button-active");
                    getAllFilterParams()
                    getSortParam()
                    getCurrentPageNumber()

                    sendingAjaxRequest(sort,min_price,max_price,category,key_word,current_page)



                });

            if (i === currentPage) {
                $btn.addClass("pagination-button-active");
            }

            $container.append($btn);
        }


    }






})















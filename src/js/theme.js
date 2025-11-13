// Add all JS development here
jQuery(function ($) {
  $(document).ready(function () {
    //Enable Homepage filter button after pageload
    $(".count-filter-submit").prop("disabled", false);
    // video carousel
    $(function () {
      // Owl Carousel
      var owl = $(".owl-carousel");
      owl.owlCarousel({
        items: 3,
        margin: 10,
        loop: true,
        nav: true,
        dots: false,
        autoplay: true,
        responsive: {
          0: {
            items: 1,
          },
          600: {
            items: 2,
          },
          1000: {
            items: 4,
          },
        },
      });
    });

    // staff carousel
    $(function () {
      // Owl Carousel
      var owl = $(".staff-carousel");
      owl.owlCarousel({
        items: 3,
        margin: 10,
        loop: true,
        autoplay: true,
        responsive: {
          0: {
            items: 1,
          },
          600: {
            items: 2,
          },
          1000: {
            items: 4,
          },
        },
      });
    });

    document.addEventListener("DOMContentLoaded", function () {
      const languageLinks = document.querySelectorAll(".language-set li a");

      languageLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
          event.preventDefault();
          this.querySelector(".language").classList.toggle("active");
        });
      });
    });

    //Datarage picker
    var startDate = $("#date-range").data("start-date");
    var endDate = $("#date-range").data("end-date");

    // $('#date-range').daterangepicker({
    //     locale: {
    //         format: 'YYYY-MM-DD'
    //     },
    //     startDate: startDate !== '' ? startDate : null,
    //     endDate: endDate !== '' ? endDate : null,
    //     autoApply: true
    // });

    //Add Product Achive page filter functions
    //Add Product Achive page filter functions
    //Add Product Achive page filter functions
    var currentPage = 1;
    var pageSize = 8;
    var initialLoad = true; // Flag to check if it's the initial page load or filter application
    var selectedTaxonomy = null; // Global variable for selected taxonomy
    var selectedSubTaxonomy = null; // Global variable for selected sub-taxonomy

    // Show product list after page is fully loaded
    $("#product-list").show();

    // Function to render the current page of products
    function renderProducts() {
      var products = $("#product-list .media-item");
      var numProducts = products.length;
      var totalPages = Math.ceil(numProducts / pageSize);

      // Reset variable values when "All" taxonomy is selected
      if (selectedTaxonomy === "all") {
        numProducts = products.length;
        totalPages = Math.ceil(numProducts / pageSize);
      }

      // Calculate the starting and ending indexes based on the current page and page size
      var startIndex = (currentPage - 1) * pageSize;
      var endIndex = startIndex + pageSize;

      // Hide all products
      products.hide();

      // Display the products within the current page range with animation
      products.slice(startIndex, endIndex).each(function (index) {
        var product = $(this);
        setTimeout(function () {
          product.fadeIn(400);
        }, index * 50); // Delay the animation for each product by 50ms
      });
    }

    // Function to initialize pagination
    function initializePagination() {
      var products = $("#product-list .media-item");
      var numProducts = products.length;
      totalPages = Math.ceil(numProducts / pageSize);

      $("#product-list").pagination({
        dataSource: Array.from(Array(totalPages).keys()), // Use an array of page numbers as the dataSource
        pageSize: 1, // Display only one page number at a time
        showPrevious: true,
        showNext: true,
        prevText: "&laquo;",
        nextText: "&raquo;",
        callback: function (data, pagination) {
          if (!initialLoad) {
            currentPage = data[0] + 1;
            renderProducts();
          }

          // Hide pagination numbers, previous, and next buttons if product count is less than 5
          if (totalPages <= 1) {
            $(
              ".paginationjs-page, .paginationjs-prev, .paginationjs-next"
            ).hide();
          } else {
            $(
              ".paginationjs-page, .paginationjs-prev, .paginationjs-next"
            ).show();
          }
        },
      });
    }

    // Function to show loading indicator
    function showLoadingIndicator() {
      $("#product-list").html(
        '<div class="loading-indicator">Loading...</div>'
      );
    }

    // Function to filter products using Ajax
    function filterProducts(selectedTaxonomy) {
      // Check if the selected taxonomy is "all"
      if (selectedTaxonomy === "all") {
        // Show all products
        $("#product-list .media-item").show();
        renderProducts();
        initializePagination();

        // Clear the taxonomy parameter from the URL
        var newURL = removeURLParameter(window.location.href, "taxonomy");
        history.pushState(null, "", newURL);
      } else {
        // Perform the Ajax request with the updated taxonomy and page number
        var ajaxData = {
          action: "filter_products",
          taxonomy: selectedTaxonomy,
          pageNumber: currentPage,
        };

        $.ajax({
          url: ajaxurl,
          type: "POST",
          data: ajaxData,
          beforeSend: function () {
            showLoadingIndicator();
          },
          success: function (response) {
            $("#product-list").html(response);
            var newURL = updateQueryStringParameter(
              window.location.href,
              "taxonomy",
              selectedTaxonomy
            );
            history.pushState(null, "", newURL);

            // Update the products, numProducts, and totalPages variables
            var products = $("#product-list .media-item");
            var numProducts = products.length;
            totalPages = Math.ceil(numProducts / pageSize);

            // Call renderProducts() to display the current page of products
            renderProducts();

            // Reinitialize the pagination after the Ajax request and products are rendered
            initializePagination();
          },
          error: function () {
            console.log("Error occurred during Ajax request.");
          },
        });
      }
    }

    // Handle the taxonomy filter click event
    $(".taxonomy-filter-item").on("click", function (e) {
      e.preventDefault();
      var clickedTaxonomy = $(this).data("taxonomy"); // Get the clicked taxonomy

      // Check if the clicked taxonomy is different from the current selected taxonomy
      if (clickedTaxonomy !== selectedTaxonomy) {
        selectedTaxonomy = clickedTaxonomy; // Update the selectedTaxonomy variable

        // Remove the 'active' class from all taxonomy filter items and add it to the clicked item
        $(".taxonomy-filter-item").removeClass("active");
        $(this).addClass("active");

        // Show/hide sub-taxonomies based on the selected parent taxonomy
        $(".sub-taxonomies").toggle(selectedTaxonomy !== "all");
        $(".sub-taxonomies").html("");
        $('.sub-taxonomy-filter-item[data-parent="' + selectedTaxonomy + '"]')
          .clone()
          .appendTo(".sub-taxonomies");

        // Reset the currentPage variable to 1 when a taxonomy filter is applied
        currentPage = 1;

        // Check if the selected taxonomy is "all"
        if (selectedTaxonomy === "all") {
          // Show all products
          $("#product-list .media-item").show();
          renderProducts();
          initializePagination();
        } else {
          // Make an Ajax request to filter products
          filterProducts(selectedTaxonomy);
        }
      }
    });

    // Handle the sub-taxonomy filter click event
    $(".sub-taxonomies").on("click", ".sub-taxonomy-filter-item", function (e) {
      e.preventDefault();

      // Scroll to the target section immediately
      const targetSection = "main-product-filter";
      $("html, body").animate(
        {
          scrollTop: $("#" + targetSection).offset().top,
        },
        0
      );
      // End Scroll to the target section immediately

      var selectedTaxonomy = $(this).data("taxonomy");

      $(".sub-taxonomy-filter-item").removeClass("active");
      $(this).addClass("active");

      // Reset the currentPage variable to 1 when a sub-taxonomy filter is applied
      currentPage = 1;

      // Make an Ajax request to filter products
      filterProducts(selectedTaxonomy);
    });

    // Function to update the query string parameter in the URL
    function updateQueryStringParameter(url, key, value) {
      //   var regex = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
      //   var separator = url.indexOf("?") !== -1 ? "&" : "?";
      //   return url.match(regex)
      //     ? url.replace(regex, "$1" + key + "=" + value + "$2")
      //     : url + separator + key + "=" + value;
    }

    // Function to remove the query string parameter from the URL
    function removeURLParameter(url, parameter) {
      var urlparts = url.split("?");
      if (urlparts.length >= 2) {
        var prefix = encodeURIComponent(parameter) + "=";
        var params = urlparts[1].split(/[&;]/g);
        return (
          urlparts[0] +
          (params.length > 0
            ? "?" +
              params
                .filter(function (param) {
                  return param.lastIndexOf(prefix, 0) !== 0;
                })
                .join("&")
            : "")
        );
      }
      return url;
    }

    // Function to make an AJAX request to get all products
    function getAllProducts() {
      var ajaxData = {
        action: "filter_products",
        taxonomy: "all",
        pageNumber: 1,
      };

      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: ajaxData,
        beforeSend: function () {
          showLoadingIndicator();
        },
        success: function (response) {
          $("#product-list").html(response);
          var newURL = removeURLParameter(window.location.href, "taxonomy");
          history.pushState(null, "", newURL);

          // Update the products, numProducts, and totalPages variables
          var products = $("#product-list .media-item");
          var numProducts = products.length;
          totalPages = Math.ceil(numProducts / pageSize);

          // Call renderProducts() to display the current page of products
          renderProducts();

          // Reinitialize the pagination after the Ajax request and products are rendered
          initializePagination();
        },
        error: function () {
          console.log("Error occurred during Ajax request.");
        },
      });
    }

    // Handle the "All" taxonomy filter click event
    $('.taxonomy-filter-item[data-taxonomy="all"]').on("click", function (e) {
      e.preventDefault();
      selectedTaxonomy = "all"; // Update the selectedTaxonomy variable

      // Remove the 'active' class from all taxonomy filter items and add it to the clicked item
      $(".taxonomy-filter-item").removeClass("active");
      $(this).addClass("active");

      // Reset the currentPage variable to 1 when the "All" taxonomy filter is applied
      currentPage = 1;

      // Make an Ajax request to get all products
      getAllProducts();
    });

    // Handle the initial page load with filterable URL
    $(document).ready(function () {
      var urlParams = new URLSearchParams(window.location.search);
      var selectedTaxonomy = urlParams.get("taxonomy");
      var selectedSubTaxonomy = urlParams.get("sub-taxonomy");

      if (!selectedTaxonomy) {
        // The taxonomy parameter is not present in the URL
        $('.taxonomy-filter-item[data-taxonomy="all"]').trigger("click");
      }

      if (selectedTaxonomy) {
        // Set the active taxonomy filter
        $(
          '.taxonomy-filter-item[data-taxonomy="' + selectedTaxonomy + '"]'
        ).trigger("click");
        initialLoad = false; // Set initialLoad flag to false when a taxonomy filter is applied

        if (selectedSubTaxonomy) {
          // Set the active sub-taxonomy filter
          $(
            '.sub-taxonomy-filter-item[data-taxonomy="' +
              selectedSubTaxonomy +
              '"]'
          ).trigger("click");
        } else if (selectedTaxonomy !== "all") {
          // Show all products if the sub-taxonomy parameter is present but not applied as a filter
          $("#product-list .media-item").hide(); // Hide all products
          filterProducts(selectedTaxonomy); // Apply the selected taxonomy filter
        } else {
          // Show all products if no taxonomy filter is applied
          $("#product-list .media-item").show();
          renderProducts();
          initializePagination();
        }
      } else {
        // Perform the initial page load without any taxonomy filter
        initialLoad = false;
        renderProducts();

        // Initialize pagination after rendering products
        initializePagination();
      }
    });

    //End Product Achive page filter functions

    //Fixed Homepage filter
    const $leftFilter = $(".left-filter");
    const $footer = $("footer");

    const observerOptions = {
      root: null, // Use the viewport as the root
      rootMargin: "0px", // No root margin
      threshold: 0,
    };

    const observer = new IntersectionObserver((entries) => {
      const entry = entries[0];
      const footerTop = $footer.offset().top;

      if (entry.isIntersecting) {
        const leftFilterTop = footerTop - $leftFilter.outerHeight();
        $leftFilter.css({
          position: "absolute",
          top: `${leftFilterTop}px`,
          bottom: "auto",
        });
      } else {
        $leftFilter.css({
          position: "fixed",
          top: "auto",
          bottom: 0,
        });
      }
    }, observerOptions);

    observer.observe($footer[0]);

    //Homepage Filter Post count display function
    $(".category-select #filter-form").submit(function (e) {
      e.preventDefault();

      var category = $("#filter-category").val();
      var startDate = $("#filter-first-range").val();
      var endDate = $("#filter-second-range").val();

      // Display the selected date range with HTML markup
      $(".selected-date-range").html(
        startDate + "<span class='inner-text'> to </span>" + endDate
    );

      // Check if category is selected
      if (category === "Select category") {
        $(".formm-validation-msg").show();
        $(".total-count-uniq").text("0");
        $(".formm-validation-msg").text("Please select category!");
      } else {
        $(".formm-validation-msg").hide();
      }

      // Check if start date is selected
      if (!startDate || !endDate || startDate === "" || endDate === "") {
        $(".formm-validation-msgs").show();
        $(".formm-validation-msgs").text("Date range not selected!");
        $(".selected-date-range").text("");
      } else {
        $(".formm-validation-msgs").hide();
      }

      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: {
          action: "update_subcategory_counts",
          category: category,
          startDate: startDate,
          endDate: endDate,
        },
        success: function (response) {
          var countData = JSON.parse(response);

          var totalSum = 0; // Initialize the total sum

          // Loop through the count data and update count values
          for (var i = 0; i < countData.length; i++) {
            var subcategoryName = countData[i].subcategoryName;
            var postCount = countData[i].postCount || 0; // Set to 0 if empty or falsy

            // Update individual count values based on subcategory name
            switch (subcategoryName) {
              case "Factual":
                $(".count-Factual-uniq").text(postCount);
                break;
              case "False":
                $(".count-False-uniq").text(postCount);
                break;
              case "Misleading":
                $(".count-Misleading-uniq").text(postCount);
                break;
              case "Partially factual":
                $(".count-Partially-factual-uniq").text(postCount);
                break;
            }

            // Add the postCount to the totalSum
            totalSum += parseInt(postCount);
          }

          // Update the total count element

          // Check if category is selected
          if (category === "Select category") {
            $(".total-count-uniq").text("0");
            $(".count-Factual-uniq").text("0");
            $(".count-False-uniq").text("0");
            $(".count-Misleading-uniq").text("0");
            $(".count-Partially-factual-uniq").text("0");
          } else {
            $(".total-count-uniq").text(totalSum);
          }
        },
        error: function (xhr, status, error) {
          // Handle error scenarios here
          var errorMsg = "An error occurred. Please try again later.";
          if (xhr.status === 500) {
            errorMsg = "Internal server error. Please contact support.";
          }
          // Display the error message on the frontend
          $(".server-error-msgs").text(errorMsg);
          $(".server-error-msgs").show();
        },
      });
    });

    $(document).ready(function () {
      // Automatically select the first category and trigger change event
      $(".category-select #filter-category")
        .val($("#filter-category option:nth-child(2)").val())
        .change();

      // Set current date as default for end date input
      var currentDate = new Date();
      var year = currentDate.getFullYear();
      var month = String(currentDate.getMonth() + 1).padStart(2, "0");
      var day = String(currentDate.getDate()).padStart(2, "0");
      var formattedDate = year + "-" + month + "-" + day;
      $("#filter-second-range").val(formattedDate);

      // Trigger form submission after selecting the first category
      $(".category-select #filter-form").submit();
    });
  });
});

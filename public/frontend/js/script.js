
// ...........PRODUCT DETAIL PAGE IMAGE GALLERY...............

document.addEventListener("DOMContentLoaded", function () {
    // Select all thumbnail links
    const thumbnails = document.querySelectorAll(".left-side-img");
    const mainImage = document.getElementById("main-image");

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default link behavior

            // Remove "active" class from all thumbnails
            thumbnails.forEach(thumb => thumb.classList.remove("active"));

            // Add "active" class to the clicked thumbnail
            this.classList.add("active");

            // Update main image source
            mainImage.src = this.querySelector("img").getAttribute("data-src");
        });
    });
});





// ................NAVBAR ACTIVE FUNCTIONALITY................
document.addEventListener("DOMContentLoaded", function () {
    // Get current page URL
    let currentUrl = window.location.pathname;

    // Select all navbar links
    let navLinks = document.querySelectorAll(".nav-link");

    navLinks.forEach(link => {
        // Get the href of each link
        let linkPath = new URL(link.href).pathname;

        // Check if the link matches the current page URL
        if (currentUrl === linkPath) {
            link.classList.add("active"); // Add active class
        } else {
            link.classList.remove("active"); // Remove active class if not matched
        }
    });
});






// ...............PRODUCT LIST PAGINATION AND AHOW PRODUCTS SCRIPT..............
// document.addEventListener("DOMContentLoaded", function () {
//     const productList = document.getElementById("product-list");
//     const dropdownButton = document.getElementById("showing-products-dropdown");
//     const dropdownItems = document.querySelectorAll(".shop-products-section .dropdown-menu .dropdown-item");
//     const paginationContainer = document.querySelector(".shop-product-pagination-container");
//     const paginationList = paginationContainer.querySelector(".pagination");

//     const products = Array.from(document.querySelectorAll(".shop-products-item"));
//     let productsPerPage = 8;
//     let currentPage = 1;

//     function renderProducts() {
//         productList.innerHTML = ""; // Clear previous products

//         const startIndex = (currentPage - 1) * productsPerPage;
//         const endIndex = startIndex + productsPerPage;
//         const visibleProducts = products.slice(startIndex, endIndex);

//         visibleProducts.forEach(product => productList.appendChild(product.cloneNode(true)));

//         updatePagination();
//     }

//     function updatePagination() {
//         const totalPages = Math.ceil(products.length / productsPerPage);
//         paginationList.innerHTML = ""; // Clear previous pagination items

//         if (totalPages > 1) {
//             paginationContainer.style.display = "flex"; // Show pagination

//             for (let i = 1; i <= totalPages; i++) {
//                 const li = document.createElement("li");
//                 const a = document.createElement("a");
//                 a.href = "#";
//                 a.textContent = i;
//                 if (i === currentPage) {
//                     a.classList.add("active"); // Highlight current page
//                 }
//                 a.addEventListener("click", function (e) {
//                     e.preventDefault();
//                     currentPage = i;
//                     renderProducts();
//                 });
//                 li.appendChild(a);
//                 paginationList.appendChild(li);
//             }
//         } else {
//             paginationContainer.style.display = "none"; // Hide pagination if only 1 page
//         }
//     }

//     // Handle dropdown selection
//     dropdownItems.forEach(item => {
//         item.addEventListener("click", function (e) {
//             e.preventDefault();
//             productsPerPage = parseInt(this.getAttribute("value"));
//             dropdownButton.textContent = this.textContent; // Update dropdown text
//             currentPage = 1; // Reset to first page
//             renderProducts();
//         });
//     });

//     // Initial render
//     renderProducts();
// });





// ................CONTACT FORM SUCCESS MESSAGE SCRIPT..............

    document.addEventListener("DOMContentLoaded", function () {
        let successMessage = document.getElementById("successMessage");

        if (successMessage) {
            setTimeout(function () {
                successMessage.style.display = "none";
            }, 3000);
        }
    });





// ...............PRODUCTS FILTER FUNCATIONALITY...............




// ...........THANK YOU FORM SCRIPT REDIRECTION.....
// setTimeout(function() {
//     window.location.href = "thank-you"; // Change to your contact form URL
// }, 5000);







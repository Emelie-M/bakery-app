function debounce(func, delay) {
    let timeoutId;
    return function (...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func.apply(this, args), delay);
    };
}

/**
 * Fetch the products matching the search term and category.
 * Returns an array of products, or null if the request failed.
 */
async function fetchProducts(searchTerm, categoryId) {
    // TODO: 1. Build the query string with URLSearchParams: add 'q' only if
    //          searchTerm is not empty, and 'category' only if categoryId is not empty.
    const params = new URLSearchParams();

    if (searchTerm !== "") {
        params.append("q", searchTerm);
    }

    if (categoryId !== "") {
        params.append("category", categoryId);
    }
    // TODO: 2. Send a GET request to `${window.APP_BASE_URL}/api/products/search?...`
    //          with fetch().
    try {
        const response = await fetch(
            `${window.APP_BASE_URL}/api/products/search?${params.toString()}`,
        );
        // TODO: 3. If the response is not OK (response.ok is false), or the request
        //          throws an error: log the error with console.error(), show the message
        //          "Failed to load products. Please try again." with showError(), and
        //          return null.
        if (!response.ok) {
            throw new Error("Request failed");
        }
        // TODO: 4. Otherwise, parse the JSON and return its products array.
        const data = await response.json();

        return data.products;
    } catch (error) {
        console.error(error);

        showError("Failed to load products. Please try again.");

        return null;
    }
}

function showError(message) {
    const container = document.getElementById("searchResults");
    container.textContent = "";
    const alert = document.createElement("div");
    alert.className = "col-12";
    alert.innerHTML = '<div class="alert alert-danger" role="alert"></div>';
    alert.firstChild.textContent = message;
    container.appendChild(alert);
}

function renderProducts(products) {
    const resultsContainer = document.getElementById("searchResults");
    const defaultContainer = document.getElementById("defaultProducts");

    if (defaultContainer) defaultContainer.style.display = "none";
    resultsContainer.textContent = "";

    if (products.length === 0) {
        const alert = document.createElement("div");
        alert.className = "col-12";
        alert.innerHTML =
            '<div class="alert alert-info" role="alert">No products found matching your search.</div>';
        resultsContainer.appendChild(alert);
        return;
    }

    products.forEach((product) => {
        resultsContainer.appendChild(createProductCard(product));
    });
}

function createProductCard(product) {
    const col = document.createElement("div");
    col.className = "col-md-4 mb-4";

    const fullDescription = product.description || "";
    const description =
        fullDescription.length > 100
            ? fullDescription.substring(0, 100) + "..."
            : fullDescription;

    col.innerHTML = `
        <div class="card h-100">
            <img
                src="${window.APP_BASE_URL}/public/${escapeHtml(product.image_path || "images/placeholder.jpg")}"
                class="card-img-top"
                alt="${escapeHtml(product.name)}"
                style="height: 200px; object-fit: cover;"
            >
            <div class="card-body">
                <h5 class="card-title">${escapeHtml(product.name)}</h5>
                <p class="card-text">${escapeHtml(description)}</p>
                <p class="fw-bold text-success">$${parseFloat(product.price).toFixed(2)}</p>
                <span class="badge bg-secondary">${escapeHtml(product.category_name || "Uncategorized")}</span>
            </div>
            <div class="card-footer">
                <a href="${escapeHtml(window.APP_BASE_URL)}/products/${escapeHtml(String(product.id))}" class="btn btn-primary btn-sm">View Details</a>
                <form action="${escapeHtml(window.APP_BASE_URL)}/cart/add" method="POST">
                    <input type="hidden" name="product_id" value="${escapeHtml(String(product.id))}">

                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    `;

    return col;
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const categoryFilter = document.getElementById("categoryFilter");
    const loadingSpinner = document.getElementById("loadingSpinner");

    // Number of the most recent search; used to ignore older responses.
    let latestRequest = 0;

    async function performSearch() {
        // TODO: 1. Add 1 to latestRequest and remember this search's number
        //          in a local constant.
        latestRequest++;
        const requestNumber = latestRequest;

        // TODO: 2. Show the spinner, then fetch the products for the trimmed
        //          search term and the selected category.
        loadingSpinner.style.display = "block";

        const products = await fetchProducts(
            searchInput.value.trim(),
            categoryFilter.value,
        );

        // TODO: 3. If a newer search started while this one was waiting
        //          (its number is no longer latestRequest), stop here
        //          without changing the page.
        if (requestNumber !== latestRequest) {
            return;
        }

        // TODO: 4. Hide the spinner. If the request failed (null), stop:
        //          fetchProducts() already displayed the error.
        //          Otherwise, render the products.
        loadingSpinner.style.display = "none";

        if (products === null) {
            return;
        }

        renderProducts(products);
    }

    const debouncedSearch = debounce(performSearch, 300);

    searchInput.addEventListener("input", debouncedSearch);
    categoryFilter.addEventListener("change", performSearch);

    searchInput.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            searchInput.value = "";
            categoryFilter.value = "";
            performSearch();
        }
    });
});

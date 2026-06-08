// ============================================================
// FILTERS FOR SHOP GRID CARDS
// ============================================================
document.addEventListener("DOMContentLoaded", function () {
    console.log("Filter script loaded");

    // Получаем карточки из виджета Shop Grid Cards
    const cards = document.querySelectorAll("#shopGrid .sh-card");
    console.log("Found cards:", cards.length);

    // Получаем элементы фильтров
    const applyBtn = document.getElementById("applyFiltersBtn") || document.getElementById("applyBtn");
    const resetBtn = document.getElementById("resetFiltersBtn") || document.getElementById("resetBtn");
    const discOnlyCheckbox = document.getElementById("discOnly");
    const priceMinInput = document.getElementById("priceMin");
    const priceMaxInput = document.getElementById("priceMax");

    // Если нет карточек — выходим
    if (cards.length === 0) {
        console.log("No cards found, exiting");
        return;
    }

    // ─── Helper: check if ANY of the card's space-separated slugs matches ANY of the selected filter slugs ───
    function matchAny(cardDataStr, selectedSlugs) {
        // If no filters selected in this group — match everything
        if (selectedSlugs.length === 0) return true;
        // If card has no data for this attribute — no match
        if (!cardDataStr || cardDataStr.trim() === "") return false;

        var cardSlugs = cardDataStr.trim().split(/\s+/);
        for (var i = 0; i < selectedSlugs.length; i++) {
            for (var j = 0; j < cardSlugs.length; j++) {
                if (cardSlugs[j] === selectedSlugs[i]) {
                    return true;
                }
            }
        }
        return false;
    }

    // ─── Collect checked values from a filter group ───
    function getChecked(className) {
        var vals = [];
        var checkboxes = document.querySelectorAll("." + className + ":checked");
        for (var i = 0; i < checkboxes.length; i++) {
            vals.push(checkboxes[i].value);
        }
        return vals;
    }

    // ─── Update counts in sidebar ───
    function updateCounts() {
        // Reset all counts to 0
        var allCounters = document.querySelectorAll(".filter-check .cnt");
        for (var i = 0; i < allCounters.length; i++) {
            if (allCounters[i]) allCounters[i].innerText = "(0)";
        }

        // Count visible cards per filter value
        for (var i = 0; i < cards.length; i++) {
            var card = cards[i];
            if (card.style.display === "none") continue;

            incrementCounts(card.getAttribute("data-cat") || "",       "filter-cat");
            incrementCounts(card.getAttribute("data-platform") || "",  "filter-platform");
            incrementCounts(card.getAttribute("data-genre") || "",     "filter-genre");
            incrementCounts(card.getAttribute("data-developer") || "", "filter-developer");
        }
    }

    function incrementCounts(dataStr, checkboxClass) {
        if (!dataStr) return;
        var slugs = dataStr.trim().split(/\s+/);
        for (var i = 0; i < slugs.length; i++) {
            if (!slugs[i]) continue;
            var cb = document.querySelector('.' + checkboxClass + '[value="' + slugs[i] + '"]');
            if (cb) {
                var filterCheck = cb.closest(".filter-check");
                if (filterCheck) {
                    var cntSpan = filterCheck.querySelector(".cnt");
                    if (cntSpan) {
                        var match = cntSpan.innerText.match(/\d+/);
                        var cnt = match ? parseInt(match[0]) : 0;
                        cntSpan.innerText = "(" + (cnt + 1) + ")";
                    }
                }
            }
        }
    }

    // ─── Main filter function ───
    function filterCards() {
        console.log("filterCards called");

        var cats  = getChecked("filter-cat");
        var plats = getChecked("filter-platform");
        var gens  = getChecked("filter-genre");
        var devs  = getChecked("filter-developer");

        var minPrice = 0;
        var maxPrice = 999999;
        var discOnly = false;

        if (priceMinInput && priceMinInput.value !== "") {
            minPrice = parseFloat(priceMinInput.value) || 0;
        }
        if (priceMaxInput && priceMaxInput.value !== "") {
            maxPrice = parseFloat(priceMaxInput.value) || 999999;
        }
        if (maxPrice === 0) maxPrice = 999999;
        if (discOnlyCheckbox) {
            discOnly = discOnlyCheckbox.checked;
        }

        console.log("Filters:", {
            cat: cats,
            platform: plats,
            genre: gens,
            developer: devs,
            price: [minPrice, maxPrice],
            discOnly: discOnly
        });

        var visibleCount = 0;

        for (var i = 0; i < cards.length; i++) {
            var card = cards[i];

            var catData  = card.getAttribute("data-cat") || "";
            var platData = card.getAttribute("data-platform") || "";
            var genData  = card.getAttribute("data-genre") || "";
            var devData  = card.getAttribute("data-developer") || "";
            var price    = parseFloat(card.getAttribute("data-price")) || 0;
            var discount = parseFloat(card.getAttribute("data-disc")) || 0;

            // All filters use matchAny — handles space-separated slugs properly
            var catMatch  = matchAny(catData,  cats);
            var platMatch = matchAny(platData, plats);
            var genMatch  = matchAny(genData,  gens);
            var devMatch  = matchAny(devData,  devs);

            var priceMatch = price >= minPrice && price <= maxPrice;
            var discMatch  = !discOnly || discount > 0;

            if (catMatch && platMatch && genMatch && devMatch && priceMatch && discMatch) {
                visibleCount++;
                card.style.display = "";
            } else {
                card.style.display = "none";
            }
        }

        console.log("Visible cards after filter:", visibleCount);

        // Update toolbar counter if exists
        var resultsCount = document.getElementById("resultsCount");
        if (resultsCount) {
            resultsCount.textContent = visibleCount;
        }

        // Update sidebar counts
        updateCounts();

        // Close sidebar on mobile
        var sidebar = document.getElementById("shopSidebar");
        if (window.innerWidth <= 900 && sidebar && sidebar.classList.contains("open")) {
            sidebar.classList.remove("open");
            var overlay = document.querySelector(".sh-overlay");
            if (overlay) overlay.classList.remove("open");
            document.body.style.overflow = "";
        }
    }

    // ─── Reset all filters ───
    function resetFilters() {
        console.log("resetFilters called");

        var allCheckboxes = document.querySelectorAll(".filter-cat, .filter-platform, .filter-genre, .filter-developer");
        for (var i = 0; i < allCheckboxes.length; i++) {
            allCheckboxes[i].checked = true;
        }

        if (priceMinInput) {
            priceMinInput.value = priceMinInput.getAttribute("value") || priceMinInput.getAttribute("min") || 0;
        }
        if (priceMaxInput) {
            priceMaxInput.value = priceMaxInput.getAttribute("value") || 100;
        }
        if (discOnlyCheckbox) {
            discOnlyCheckbox.checked = false;
        }

        filterCards();
    }

    // ─── Attach events ───
    if (applyBtn) {
        applyBtn.addEventListener("click", filterCards);
        console.log("Apply button event attached");
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", resetFilters);
        console.log("Reset button event attached");
    }

    // ─── Initial count update (DON'T filter — just update the counter numbers) ───
    setTimeout(function () {
        console.log("Initial count update");
        updateCounts();
    }, 500);
});


(function () {
    "use strict";

    const menuButton = document.querySelector(".menu-button");
    const navigation = document.querySelector(".navigation");

    menuButton?.addEventListener("click", function () {
        const isOpen = menuButton.getAttribute("aria-expanded") === "true";
        menuButton.setAttribute("aria-expanded", String(!isOpen));
        navigation.classList.toggle("is-open", !isOpen);
    });

    navigation?.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
            menuButton?.setAttribute("aria-expanded", "false");
            navigation.classList.remove("is-open");
        });
    });

    const petTabs = document.querySelectorAll(".pet-tab");
    const breedImage = document.querySelector("#breed-image");
    const breedFeature = document.querySelector("#breed-feature");
    const breedTitle = document.querySelector("#breed-title");
    const breedSubtitle = document.querySelector("#breed-subtitle");
    const priceTable = document.querySelector("#breed-price-table tbody");
    const priceEmpty = document.querySelector("#price-empty");
    const priceTableWrap = document.querySelector("#price-table-wrap");
    const smallPetsPrices = document.querySelector("#small-pets-prices");
    const catPriceTable = document.querySelector("#cat-price-table");
    const catPriceEmpty = document.querySelector("#cat-price-empty");
    const rabbitPriceTable = document.querySelector("#rabbit-price-table");
    const rabbitPriceEmpty = document.querySelector("#rabbit-price-empty");
    const priceDataElement = document.querySelector("#breed-price-data");
    const breedPriceData = priceDataElement ? JSON.parse(priceDataElement.textContent) : {};
    const breedImagePlaceholder = document.querySelector("#breed-image-placeholder");
    const searchInput = document.querySelector("#service-search");
    const serviceCards = Array.from(document.querySelectorAll(".service-card"));
    const noResults = document.querySelector("#no-results");
    const breedOptions = Array.from(document.querySelectorAll("#dog-breed-suggestions option"));
    const breedNames = breedOptions.map(function (option) {
        return option.value.toLocaleLowerCase("ru");
    });
    const akitaOption = breedOptions.find(function (option) {
        return option.value.toLocaleLowerCase("ru") === "акита-ину";
    });
    const catOption = breedOptions.find(function (option) { return option.dataset.pet === "cat"; });

    const renderPrices = function (tableBody, emptyMessage, services) {
        tableBody.replaceChildren();
        services.forEach(function (item) {
            const row = document.createElement("tr");
            const serviceCell = document.createElement("th");
            serviceCell.scope = "row";
            serviceCell.textContent = item.service;
            row.appendChild(serviceCell);

            ["junior", "groomer", "senior", "top"].forEach(function (level) {
                const cell = document.createElement("td");
                const price = item.prices[level];
                cell.textContent = price === undefined ? "—" : new Intl.NumberFormat("ru-RU").format(price);
                row.appendChild(cell);
            });
            tableBody.appendChild(row);
        });
        emptyMessage.hidden = services.length > 0;
    };

    const updateBreedPreview = function (option) {
        const name = option ? option.value : "Акита-ину";
        const imageUrl = option ? option.dataset.imageUrl : "/assets/images/akita-inu.png";
        const isSmallPet = option && option.dataset.pet !== "dog";
        breedFeature.classList.toggle("is-small-pets", Boolean(isSmallPet));
        breedTitle.textContent = isSmallPet ? "КОШКИ И КРОЛИКИ" : name.toLocaleUpperCase("ru");
        const services = breedPriceData[name] || [];
        breedSubtitle.textContent = isSmallPet ? "услуги и цены" : services.map(function (item) { return item.service; }).join(" · ");
        priceTableWrap.hidden = Boolean(isSmallPet);
        smallPetsPrices.hidden = !isSmallPet;

        if (isSmallPet) {
            renderPrices(catPriceTable, catPriceEmpty, breedPriceData.Кошка || []);
            renderPrices(rabbitPriceTable, rabbitPriceEmpty, breedPriceData.Кролик || []);
        } else {
            renderPrices(priceTable, priceEmpty, services);
        }

        if (isSmallPet) {
            breedImage.hidden = true;
            breedImagePlaceholder.hidden = true;
        } else if (imageUrl) {
            breedImage.src = imageUrl;
            breedImage.alt = name;
            breedImage.hidden = false;
            breedImagePlaceholder.hidden = true;
        } else {
            breedImage.hidden = true;
            breedImagePlaceholder.hidden = false;
        }
    };

    updateBreedPreview(akitaOption);

    petTabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            petTabs.forEach(function (item) {
                item.classList.remove("is-active");
                item.setAttribute("aria-selected", "false");
            });

            tab.classList.add("is-active");
            tab.setAttribute("aria-selected", "true");
            searchInput.value = "";

            const selectedOption = tab.dataset.pet === "small" ? catOption : akitaOption;
            if (selectedOption) searchInput.value = selectedOption.value;
            updateBreedPreview(selectedOption);
        });
    });

    searchInput?.addEventListener("input", function () {
        const query = searchInput.value.trim().toLocaleLowerCase("ru");
        const selectedBreed = breedOptions.find(function (option) {
            return option.value.toLocaleLowerCase("ru") === query;
        });

        if (selectedBreed) {
            const isSmallPet = selectedBreed.dataset.pet !== "dog";
            petTabs.forEach(function (tab) {
                const active = (tab.dataset.pet === "small") === isSmallPet;
                tab.classList.toggle("is-active", active);
                tab.setAttribute("aria-selected", String(active));
            });
            updateBreedPreview(selectedBreed);
        } else if (!query) {
            const smallTabActive = document.querySelector('.pet-tab[data-pet="small"].is-active');
            const defaultOption = smallTabActive ? catOption : akitaOption;
            if (defaultOption) updateBreedPreview(defaultOption);
        }

        if (query.length >= 2 && breedNames.some(function (name) { return name.includes(query); })) {
            serviceCards.forEach(function (card) { card.hidden = false; });
            noResults.hidden = true;
            return;
        }

        let visibleCount = 0;

        serviceCards.forEach(function (card) {
            const searchableText = (card.dataset.search + " " + card.textContent).toLocaleLowerCase("ru");
            const matches = searchableText.includes(query);
            card.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        noResults.hidden = visibleCount > 0;
    });

    const specialistSlider = document.querySelector("[data-specialist-slider]");
    if (specialistSlider) {
        const viewport = specialistSlider.querySelector("[data-specialist-viewport]");
        const cards = Array.from(specialistSlider.querySelectorAll(".specialist-card"));
        const previousButton = specialistSlider.querySelector("[data-specialist-prev]");
        const nextButton = specialistSlider.querySelector("[data-specialist-next]");
        const counter = specialistSlider.querySelector("[data-specialist-counter]");

        const updateSliderControls = function () {
            const firstCard = cards[0];
            const trackStyle = window.getComputedStyle(firstCard.parentElement);
            const gap = parseFloat(trackStyle.columnGap || trackStyle.gap) || 0;
            const step = firstCard.getBoundingClientRect().width + gap;
            const visibleCards = Math.max(1, Math.round(viewport.clientWidth / step));
            const pages = Math.ceil(cards.length / visibleCards);
            const page = Math.min(pages, Math.floor((viewport.scrollLeft + 1) / viewport.clientWidth) + 1);

            previousButton.disabled = viewport.scrollLeft <= 1;
            nextButton.disabled = viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 1;
            counter.textContent = page + " / " + pages;
        };

        previousButton.addEventListener("click", function () {
            viewport.scrollBy({ left: -viewport.clientWidth, behavior: "smooth" });
        });
        nextButton.addEventListener("click", function () {
            viewport.scrollBy({ left: viewport.clientWidth, behavior: "smooth" });
        });
        viewport.addEventListener("scroll", updateSliderControls, { passive: true });
        window.addEventListener("resize", updateSliderControls);
        updateSliderControls();
    }
})();

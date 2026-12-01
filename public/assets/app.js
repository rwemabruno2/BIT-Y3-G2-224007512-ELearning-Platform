document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.querySelector("#course-search");
    const courseGrid = document.querySelector("#course-grid");
    const emptyState = document.querySelector("#empty-courses");
    const searchStatus = document.querySelector("#search-status");

    document.querySelectorAll("form[novalidate]").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });

    document.querySelectorAll("form[data-confirm]").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    if (searchInput === null || courseGrid === null) {
        return;
    }

    let searchTimer;
    let activeController;

    function makeCourseCard(course, index) {
        const article = document.createElement("article");
        article.className = "course-card";

        const art = document.createElement("div");
        art.className = "course-art course-art-" + (index % 4);
        const initial = document.createElement("span");
        initial.textContent = course.title.substring(0, 1).toUpperCase();
        const lessonCount = document.createElement("small");
        lessonCount.textContent = course.lesson_count + " lessons";
        art.append(initial, lessonCount);

        const body = document.createElement("div");
        body.className = "course-card-body";
        const instructor = document.createElement("span");
        instructor.className = "card-meta";
        instructor.textContent = "BY " + course.instructor_name.toUpperCase();
        const heading = document.createElement("h3");
        const titleLink = document.createElement("a");
        titleLink.href = "?route=course&id=" + encodeURIComponent(course.course_id);
        titleLink.textContent = course.title;
        heading.append(titleLink);
        const summary = document.createElement("p");
        summary.className = "course-summary";
        summary.textContent = course.description.length > 112 ? course.description.substring(0, 109) + "…" : course.description;

        const footer = document.createElement("div");
        footer.className = "course-card-bottom";
        const price = document.createElement("span");
        price.className = "price";
        price.textContent = Number(course.price) === 0 ? "Free" : "$" + Number(course.price).toFixed(2);
        const viewLink = document.createElement("a");
        viewLink.className = "text-link";
        viewLink.href = titleLink.href;
        viewLink.textContent = "View course →";
        footer.append(price, viewLink);
        body.append(instructor, heading, summary, footer);
        article.append(art, body);
        return article;
    }

    async function searchCourses() {
        if (activeController !== undefined) {
            activeController.abort();
        }
        activeController = new AbortController();
        searchInput.setAttribute("aria-busy", "true");
        searchStatus.textContent = "Searching courses…";

        try {
            const url = new URL(searchInput.dataset.api, window.location.href);
            url.searchParams.set("search", searchInput.value.trim());
            const response = await fetch(url.toString(), {
                headers: { Accept: "application/json" },
                signal: activeController.signal
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.message || "Course search failed.");
            }

            const fragment = document.createDocumentFragment();
            result.data.forEach(function (course, index) {
                fragment.append(makeCourseCard(course, index));
            });
            courseGrid.replaceChildren(fragment);
            emptyState.classList.toggle("hidden", result.data.length > 0);
            searchStatus.textContent = result.meta.count + (result.meta.count === 1 ? " course found." : " courses found.");
        } catch (error) {
            if (error.name !== "AbortError") {
                searchStatus.textContent = error.message || "Could not load courses. Please try again.";
            }
        } finally {
            searchInput.removeAttribute("aria-busy");
        }
    }

    searchInput.addEventListener("input", function () {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(searchCourses, 300);
    });
});

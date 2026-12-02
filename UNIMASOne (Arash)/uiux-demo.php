<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIMASOne | Event Explorer</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #24324a;
        }

        header {
            background: #173b70;
            color: white;
            padding: 24px 6%;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 36px;
        }

        header p {
            margin-bottom: 4px;
        }

        main {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 20px;
        }

        .filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select, button {
            font: inherit;
        }

        #search, #category {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            font-size: 16px;
        }

        #search {
            flex: 1;
            min-width: 200px;
        }

        #category {
            min-width: 180px;
        }

        #status {
            margin-bottom: 16px;
        }

        .events {
            display: grid;
            grid-template-columns: repeat(
                auto-fit, minmax(230px, 1fr)
            );
            gap: 20px;
        }

        .event-card {
            overflow: hidden;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px #17255412;
        }

        .poster {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: #e5ecf8;
            color: #42618c;
            text-align: center;
            overflow: hidden;
        }

        .poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .poster-placeholder {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
        }

        .poster-icon {
            font-size: 42px;
        }

        .event-info {
            padding: 20px;
        }

        .category-label {
            color: #2458a6;
            font-weight: bold;
            font-size: 13px;
            margin-top: 0;
        }

        .event-info h3 {
            font-size: 20px;
            margin: 12px 0;
        }

        .event-info p {
            line-height: 1.5;
        }

        .upload-section {
            margin-top: 40px;
            padding: 24px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px #17255412;
        }

        .upload-section h2 {
            margin-top: 0;
        }

        .upload-form {
            display: grid;
            gap: 14px;
        }

        .upload-form label {
            font-weight: bold;
        }

        .upload-form input,
        .upload-form select,
        .upload-form textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
        }

        .upload-form textarea {
            min-height: 90px;
            resize: vertical;
        }

        .primary-button {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #173b70;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .primary-button:hover {
            background: #2458a6;
        }

        .secondary-button {
            margin-top: 8px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            cursor: pointer;
        }

        .note {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            header {
                padding: 20px;
            }

            header h1 {
                font-size: 30px;
            }

            main {
                margin-top: 20px;
                padding: 0 14px;
            }

            .filters {
                flex-direction: column;
            }

            #search, #category {
                width: 100%;
            }

            .poster {
                height: 180px;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>UNIMASOne</h1>
        <p>Discover events happening on campus.</p>
    </header>

    <main>
        <section aria-labelledby="explore-heading">
            <h2 id="explore-heading">Explore Events</h2>

            <div class="filters">
                <input
                    id="search"
                    type="search"
                    placeholder="Search events..."
                    aria-label="Search events"
                >

                <select id="category" aria-label="Filter by category">
                    <option value="All">All categories</option>
                    <option value="Academic">Academic</option>
                    <option value="Social">Social</option>
                    <option value="Sports">Sports</option>
                </select>
            </div>

            <p id="status" role="status" aria-live="polite">
                Loading events...
            </p>

            <section class="events" id="events"
                     aria-label="Campus events">
            </section>
        </section>

        <section class="upload-section" aria-labelledby="upload-heading">
            <h2 id="upload-heading">Submit an Event Poster</h2>

            <p class="note">
                Preview an event poster and enter event details.
                This demonstration does not save submissions permanently.
            </p>

            <form class="upload-form" id="upload-form">
                <div>
                    <label for="event-title">Event title</label>
                    <input
                        id="event-title"
                        type="text"
                        placeholder="Enter event title"
                        required
                    >
                </div>

                <div>
                    <label for="event-category">Category</label>
                    <select id="event-category" required>
                        <option value="">Select a category</option>
                        <option value="Academic">Academic</option>
                        <option value="Social">Social</option>
                        <option value="Sports">Sports</option>
                    </select>
                </div>

                <div>
                    <label for="event-date">Event date</label>
                    <input id="event-date" type="date" required>
                </div>

                <div>
                    <label for="event-description">Description</label>
                    <textarea
                        id="event-description"
                        placeholder="Describe your event"
                        required
                    ></textarea>
                </div>

                <div>
                    <label for="event-poster">Choose a poster image</label>
                    <input
                        id="event-poster"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <p class="note">
                        JPG, PNG or WebP. Maximum file size: 5 MB.
                    </p>
                </div>

                <div class="poster" id="poster-preview">
                    <div class="poster-placeholder">
                        <span class="poster-icon" aria-hidden="true">🖼️</span>
                        <span>Your poster preview will appear here</span>
                    </div>
                </div>

                <button class="primary-button" type="submit">
                    Preview Event
                </button>

                <p id="upload-status" role="status" aria-live="polite"></p>
            </form>
        </section>
    </main>

    <script>
        const eventContainer = document.getElementById("events");
        const searchInput = document.getElementById("search");
        const categorySelect = document.getElementById("category");
        const status = document.getElementById("status");

        const uploadForm = document.getElementById("upload-form");
        const titleInput = document.getElementById("event-title");
        const eventCategoryInput = document.getElementById("event-category");
        const dateInput = document.getElementById("event-date");
        const descriptionInput = document.getElementById("event-description");
        const posterInput = document.getElementById("event-poster");
        const posterPreview = document.getElementById("poster-preview");
        const uploadStatus = document.getElementById("upload-status");

        let events = [];
        let selectedPosterUrl = "";

        const samplePosters = {
            Academic: {
                icon: "🎓",
                text: "Academic Event"
            },
            Social: {
                icon: "🎉",
                text: "Campus Community"
            },
            Sports: {
                icon: "🏆",
                text: "Sports Event"
            }
        };

        function createPoster(category, posterUrl) {
            const poster = document.createElement("div");
            poster.className = "poster";

            if (posterUrl) {
                const image = document.createElement("img");
                image.src = posterUrl;
                image.alt = "Poster for this event";
                poster.appendChild(image);
            } else {
                const placeholder = document.createElement("div");
                placeholder.className = "poster-placeholder";

                const details = samplePosters[category] || {
                    icon: "📅",
                    text: "Campus Event"
                };

                const icon = document.createElement("span");
                icon.className = "poster-icon";
                icon.setAttribute("aria-hidden", "true");
                icon.textContent = details.icon;

                const label = document.createElement("span");
                label.textContent = details.text + " Poster";

                placeholder.append(icon, label);
                poster.appendChild(placeholder);
            }

            return poster;
        }

        function displayEvents() {
            const keyword = searchInput.value.trim().toLowerCase();
            const selectedCategory = categorySelect.value;

            const filteredEvents = events.filter(event => {
                const title = String(event.title || "").toLowerCase();
                const description = String(event.description || "").toLowerCase();

                const matchesSearch =
                    title.includes(keyword) ||
                    description.includes(keyword);

                const matchesCategory =
                    selectedCategory === "All" ||
                    event.category === selectedCategory;

                return matchesSearch && matchesCategory;
            });

            eventContainer.replaceChildren();

            if (filteredEvents.length === 0) {
                status.textContent = "No matching events found.";
                return;
            }

            status.textContent =
                `${filteredEvents.length} event(s) found.`;

            filteredEvents.forEach(event => {
                const card = document.createElement("article");
                card.className = "event-card";

                card.appendChild(
                    createPoster(event.category, event.poster || "")
                );

                const info = document.createElement("div");
                info.className = "event-info";

                const category = document.createElement("p");
                category.className = "category-label";
                category.textContent = event.category || "Campus";

                const title = document.createElement("h3");
                title.textContent = event.title || "Untitled event";

                const date = document.createElement("p");
                date.textContent = "Date: " + (event.date || "TBA");

                const description = document.createElement("p");
                description.textContent =
                    event.description || "No description available.";

                info.append(category, title, date, description);
                card.appendChild(info);
                eventContainer.appendChild(card);
            });
        }

        async function loadEvents() {
            try {
                const response = await fetch("events.json");

                if (!response.ok) {
                    throw new Error("Could not load events.json");
                }

                const data = await response.json();

                if (!Array.isArray(data)) {
                    throw new Error("events.json must contain a JSON array.");
                }

                events = data;
                displayEvents();
            } catch (error) {
                status.textContent =
                    "Unable to load events. Please check events.json.";
                console.error("Event loading error:", error);
            }
        }

        searchInput.addEventListener("input", displayEvents);
        categorySelect.addEventListener("change", displayEvents);

        posterInput.addEventListener("change", () => {
            uploadStatus.textContent = "";

            if (selectedPosterUrl) {
                URL.revokeObjectURL(selectedPosterUrl);
                selectedPosterUrl = "";
            }

            posterPreview.replaceChildren();

            const file = posterInput.files[0];

            if (!file) {
                posterPreview.appendChild(
                    createPoster(eventCategoryInput.value, "")
                );
                return;
            }

            if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
                uploadStatus.textContent =
                    "Please choose a JPG, PNG or WebP image.";
                posterInput.value = "";
                posterPreview.appendChild(createPoster("", ""));
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                uploadStatus.textContent =
                    "The image is too large. Please choose an image under 5 MB.";
                posterInput.value = "";
                posterPreview.appendChild(createPoster("", ""));
                return;
            }

            selectedPosterUrl = URL.createObjectURL(file);

            const image = document.createElement("img");
            image.src = selectedPosterUrl;
            image.alt = "Selected event poster preview";

            posterPreview.appendChild(image);
        });

        eventCategoryInput.addEventListener("change", () => {
            if (!posterInput.files.length) {
                posterPreview.replaceChildren(
                    createPoster(eventCategoryInput.value, "")
                );
            }
        });

        uploadForm.addEventListener("submit", event => {
            event.preventDefault();

            const title = titleInput.value.trim();
            const category = eventCategoryInput.value;
            const date = dateInput.value;
            const description = descriptionInput.value.trim();
            const posterFile = posterInput.files[0];

            if (!title || !category || !date || !description) {
                uploadStatus.textContent =
                    "Please complete all required fields.";
                return;
            }

            if (posterFile && !selectedPosterUrl) {
                uploadStatus.textContent =
                    "Please select a valid poster image.";
                return;
            }

            const newEvent = {
                title: title,
                category: category,
                date: new Date(date + "T00:00:00").toLocaleDateString(
                    "en-GB",
                    {
                        day: "numeric",
                        month: "long",
                        year: "numeric"
                    }
                ),
                description: description,
                poster: selectedPosterUrl
            };

            events.push(newEvent);
            displayEvents();

            uploadStatus.textContent =
                "Event preview added! It is temporary and will disappear when the page reloads.";

            uploadForm.reset();

            if (selectedPosterUrl) {
                URL.revokeObjectURL(selectedPosterUrl);
                selectedPosterUrl = "";
            }

            posterPreview.replaceChildren(createPoster("", ""));
        });

        loadEvents();
    </script>
</body>
</html>

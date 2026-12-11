const container = document.getElementById("Container");

fetch("tickets.json", { cache: "no-store" })
    .then(response => response.json())
    .then(tickets => {
        if (tickets.length === 0) {
            container.textContent = "No lost items reported yet.";
            return;
        }

        // Show newest tickets first
        tickets.reverse().forEach(ticket => {
            const card = document.createElement("div");
            card.style.borderBottom = "1px solid #cbd5e1";
            card.style.padding = "12px 0";

            const title = document.createElement("h4");
            title.textContent = ticket.lost_item;
            title.style.margin = "0 0 5px 0";
            title.style.color = "#1e3a8a";

            const desc = document.createElement("p");
            desc.textContent = ticket.description || "No description provided.";
            desc.style.margin = "0 0 5px 0";

            card.append(title, desc);

            if (ticket.image) {
                const img = document.createElement("img");
                img.src = ticket.image;
                img.alt = ticket.lost_item;
                img.className = "ticket-image";
                card.appendChild(img);
            }

            const contact = document.createElement("small");
            contact.textContent = `Owner: ${ticket.user_name} | WhatsApp: ${ticket.whatsapp}`;
            contact.style.display = "block";
            contact.style.marginBottom = "8px";

            const deleteBtn = document.createElement("button");
            deleteBtn.textContent = "Mark as Found (Delete)";
            deleteBtn.style.backgroundColor = "#dc2626";
            deleteBtn.style.padding = "6px 12px";
            deleteBtn.style.fontSize = "14px";

            deleteBtn.addEventListener("click", () => {
                if (!confirm("Remove this ticket?")) return;

                fetch("backend.php", {
                    method: "POST",
                    body: new URLSearchParams({ delete_id: ticket.id })
                }).then(response => {
                    if (response.ok) {
                        card.remove();
                        if (container.children.length === 0) {
                            container.textContent = "No lost items reported yet.";
                        }
                    }
                });
            });

            card.append(contact, deleteBtn);
            container.appendChild(card);
        });
    })
    .catch(() => {
        container.textContent = "No lost items reported yet.";
    });

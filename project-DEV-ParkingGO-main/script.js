
document.addEventListener("DOMContentLoaded", function () {

    // Date minimale = aujourd'hui
    const dateInput = document.getElementById("date");

    if (dateInput) {
        const today = new Date();
        const localDate = new Date(
            today.getTime() - today.getTimezoneOffset() * 60000
        ).toISOString().split("T")[0];

        dateInput.min = localDate;
    }

    console.log("ParkiGo est prêt !");
});

document.addEventListener("DOMContentLoaded", () => {
    const calme = matchMedia("(prefers-reduced-motion: reduce)").matches;
    window.lucide?.createIcons();

    const nav = document.querySelector(".navbar");
    if (nav) {
        const b = document.createElement("button");
        b.className = "burger"; b.textContent = "☰"; b.setAttribute("aria-label", "Menu");
        b.onclick = () => nav.classList.toggle("open");
        nav.querySelector(".logo").after(b);
    }

    if (!calme) {
        const obs = new IntersectionObserver(es => es.forEach(e => {
            if (e.isIntersecting) { e.target.classList.remove("hidden"); obs.unobserve(e.target); }
        }), { threshold: .1 });
        document.querySelectorAll(".service-card,.card,.about,.section-title").forEach(el => {
            el.classList.add("reveal", "hidden"); obs.observe(el);
        });
        if (matchMedia("(pointer: fine)").matches) document.querySelectorAll(".service-card").forEach(c => {
            c.onmousemove = e => requestAnimationFrame(() => {
                const r = c.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
                c.style.transform = `perspective(800px) rotateX(${-y * 8}deg) rotateY(${x * 8}deg) translateY(-8px) scale(1.02)`;
            });
            c.onmouseleave = () => requestAnimationFrame(() => c.style.transform = "");
        });
    }

    document.addEventListener("click", e => {
        const t = e.target.closest(".btn,button");
        if (!t || calme) return;
        const r = t.getBoundingClientRect(), s = document.createElement("span"), d = Math.max(r.width, r.height);
        s.className = "ripple";
        s.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX - r.left - d / 2}px;top:${e.clientY - r.top - d / 2}px`;
        t.append(s); setTimeout(() => s.remove(), 600);
    });

    const loader = document.createElement("div");
    loader.className = "loader"; loader.hidden = true; loader.style.display = "none";
    document.body.append(loader);
    const charge = on => loader.style.display = on ? "grid" : "none";
    document.querySelectorAll("form:not([method=post])").forEach(f => f.addEventListener("submit", () => charge(true)));
    addEventListener("pageshow", () => charge(false));

    // Géocodage Nominatim : uniquement au clic, une requête à la fois
    let dernier = 0;
    document.querySelectorAll(".geo").forEach(b => b.onclick = async () => {
        if (Date.now() - dernier < 1100) return;
        dernier = Date.now();
        const f = b.closest("form"), lien = f.querySelector("a");
        try {
            const rep = await fetch("https://nominatim.openstreetmap.org/search?format=json&limit=1&q=" + encodeURIComponent(f.dataset.adresse));
            const [p] = await rep.json();
            if (!p) return alert("Adresse introuvable. Saisissez les coordonnées à la main.");
            f.latitude.value = p.lat; f.longitude.value = p.lon;
            lien.href = `https://www.openstreetmap.org/?mlat=${p.lat}&mlon=${p.lon}#map=18/${p.lat}/${p.lon}`;
            lien.hidden = false;
        } catch { alert("Service de géocodage indisponible."); }
    });

    const el = document.getElementById("map");
    if (!el || !window.L) return;
    const map = L.map(el).setView([31.8, -7.1], 6), groupe = L.layerGroup().addTo(map);
    charge(true);
    const fond = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19, attribution: "&copy; OpenStreetMap" });
    fond.once("load", () => charge(false)).addTo(map);
    setTimeout(() => charge(false), 4000);

    const liste = JSON.parse(el.dataset.parkings), focus = Number(el.dataset.focus);
    const base = location.pathname.includes("/automobiliste/") ? "../" : "";
    const val = id => document.getElementById(id);
    function afficher() {
        groupe.clearLayers();
        const points = [];
        liste.filter(p =>
            p.ville.toLowerCase().includes((val("f-ville")?.value || "").toLowerCase()) &&
            (!val("f-prix")?.value || Number(p.prix) <= Number(val("f-prix").value)) &&
            (!val("f-dispo")?.checked || p.libres > 0)
        ).forEach(p => {
            const box = document.createElement("div");
            const ligne = (tag, txt) => { const x = document.createElement(tag); x.textContent = txt; box.append(x); return x; };
            ligne("h3", p.nom); ligne("p", `${p.adresse}, ${p.ville}`);
            if (p.prix) ligne("p", `${p.prix} DH/h, ${p.libres} place(s) libre(s)`);
            ligne("a", "Voir les détails").href = `${base}parking.php?id=${p.id}`;
            box.append(" | ");
            ligne("a", "Réserver").href = `${base}reservation.php?ville=${encodeURIComponent(p.ville)}`;
            const m = L.marker([p.lat, p.lng]).addTo(groupe).bindPopup(box);
            points.push([p.lat, p.lng]);
            if (Number(p.id) === focus) setTimeout(() => { map.setView([p.lat, p.lng], 17); m.openPopup(); });
        });
        if (points.length) map.fitBounds(points, { maxZoom: 15 });
    }
    ["f-ville", "f-prix", "f-dispo"].forEach(id => val(id)?.addEventListener("input", afficher));
    val("moi")?.addEventListener("click", () => map.locate({ setView: true, maxZoom: 15 }));
    map.on("locationfound", e => L.circleMarker(e.latlng).addTo(map).bindPopup("Vous êtes ici"));
    map.on("locationerror", () => alert("Position indisponible."));
    afficher();
});

// Icônes automatiques sur les titres, boutons et liens
document.addEventListener("DOMContentLoaded", () => {
    const icones = [["notification","bell"],["réservation","ticket"],["utilisateur","users"],["entreprise","building-2"],["gps","map-pin"],["ajouter","plus-circle"],["parking","square-parking"],["automobiliste","users"],["places","car"],["annul","x-circle"],["marquer","check"],["désactiver","power"],["activer","power"],["enregistrer","save"],["créer","user-plus"],["chercher","search"],["rechercher","search"],["position","locate"],["connecter","log-in"],["inscri","user-plus"],["connexion","log-in"],["accueil","home"],["réserver","calendar-check"],["carte","map"],["espace","layout-dashboard"],["localisation","map-pin"],["itinéraire","navigation"],["détails","info"]];
    document.querySelectorAll("main h1, main h2, .app button, .app .btn, .app .card, .app td a, .navbar nav a, .nav-buttons a, .auth-submit").forEach(el => {
        if (el.querySelector("svg, [data-lucide], h2, form, img, canvas")) return;
        const trouve = icones.find(([mot]) => el.textContent.toLowerCase().includes(mot));
        if (!trouve) return;
        const i = document.createElement("i"); i.dataset.lucide = trouve[1]; el.prepend(i);
    });
    window.lucide?.createIcons();

    const c = document.getElementById("ticket");
    if (!c) return;
    const t = JSON.parse(c.dataset.ticket), x = c.getContext("2d");
    const ecrire = (txt, px, py, taille = 26, couleur = "#0b1533") => { x.font = `bold ${taille}px Arial`; x.fillStyle = couleur; x.fillText(txt, px, py, 820); };
    x.fillStyle = "#fff"; x.fillRect(0, 0, 900, 520);
    x.fillStyle = "#1d4ed8"; x.fillRect(0, 0, 900, 100);
    ecrire("ParkiGo · TICKET", 40, 65, 40, "#fff");
    ecrire(t.parking, 40, 160, 36); ecrire(t.adresse, 40, 200, 22, "#64748b");
    [["Client", t.client], ["Arrivée", t.arrivee], ["Départ", t.depart], ["Total", t.total], ["Contact", t.contact]].forEach(([k, v], n) => { ecrire(k, 40, 250 + n * 40, 22, "#64748b"); ecrire(v, 220, 250 + n * 40); });
    x.setLineDash([12, 10]); x.strokeStyle = "#94a3b8"; x.beginPath(); x.moveTo(20, 440); x.lineTo(880, 440); x.stroke();
    ecrire(t.code, 40, 490, 34, "#1d4ed8");
    document.getElementById("t-img").onclick = () => { const a = document.createElement("a"); a.href = c.toDataURL("image/png"); a.download = `ticket-${t.code}.png`; a.click(); };
    document.getElementById("t-pdf").onclick = () => {
        if (!window.jspdf) return alert("PDF indisponible : vérifiez la connexion Internet.");
        const pdf = new window.jspdf.jsPDF({ orientation: "landscape", unit: "px", format: [900, 520] });
        pdf.addImage(c.toDataURL("image/png"), "PNG", 0, 0, 900, 520); pdf.save(`ticket-${t.code}.pdf`);
    };
});

// Notifications du responsable : vérification toutes les 10 secondes
document.addEventListener("DOMContentLoaded", () => {
    const cloche = document.querySelector(".cloche");
    if (!cloche) return;
    let avant = null;
    async function verifier() {
        try {
            const { non_lues: n } = await (await fetch(cloche.dataset.api)).json();
            cloche.querySelector("b").textContent = n || "";
            if (avant !== null && n > avant) {
                const t = document.createElement("a");
                t.className = "toast"; t.href = cloche.href; t.textContent = "🔔 Nouvelle notification : voir";
                document.body.append(t); setTimeout(() => t.remove(), 8000);
            }
            avant = n;
        } catch { /* nouvel essai au prochain passage */ }
    }
    verifier(); setInterval(verifier, 10000);
});

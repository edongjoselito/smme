(() => {
  "use strict";

  const header = document.querySelector(".site-header");
  const navToggle = document.querySelector(".nav-toggle");
  const nav = document.querySelector(".primary-nav");
  const backToTop = document.querySelector(".back-to-top");
  const toast = document.querySelector(".toast");
  const toastText = toast?.querySelector("span");

  const closeNav = () => {
    if (!navToggle || !nav) return;
    navToggle.setAttribute("aria-expanded", "false");
    navToggle.setAttribute("aria-label", "Open navigation");
    nav.classList.remove("is-open");
    document.body.classList.remove("nav-open");
  };

  navToggle?.addEventListener("click", () => {
    const willOpen = navToggle.getAttribute("aria-expanded") !== "true";
    navToggle.setAttribute("aria-expanded", String(willOpen));
    navToggle.setAttribute("aria-label", willOpen ? "Close navigation" : "Open navigation");
    nav?.classList.toggle("is-open", willOpen);
    document.body.classList.toggle("nav-open", willOpen);
  });

  nav?.querySelectorAll("a").forEach((link) => link.addEventListener("click", closeNav));

  document.addEventListener("click", (event) => {
    if (!nav?.classList.contains("is-open")) return;
    if (!nav.contains(event.target) && !navToggle?.contains(event.target)) closeNav();
  });

  const navDropdown = document.querySelector(".nav-dropdown");
  const navDropdownToggle = navDropdown?.querySelector(".nav-dropdown__toggle");

  navDropdownToggle?.addEventListener("click", () => {
    const willOpen = !navDropdown.classList.contains("is-open");
    navDropdown.classList.toggle("is-open", willOpen);
    navDropdownToggle.setAttribute("aria-expanded", String(willOpen));
  });

  document.addEventListener("click", (event) => {
    if (!navDropdown?.classList.contains("is-open") || navDropdown.contains(event.target)) return;
    navDropdown.classList.remove("is-open");
    navDropdownToggle?.setAttribute("aria-expanded", "false");
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || !navDropdown?.classList.contains("is-open")) return;
    navDropdown.classList.remove("is-open");
    navDropdownToggle?.setAttribute("aria-expanded", "false");
    navDropdownToggle?.focus();
  });

  const handleScroll = () => {
    const scrolled = window.scrollY > 12;
    header?.classList.toggle("is-scrolled", scrolled);
    backToTop?.classList.toggle("is-visible", window.scrollY > 650);
  };
  handleScroll();
  window.addEventListener("scroll", handleScroll, { passive: true });
  backToTop?.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

  const revealItems = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -35px" });
    revealItems.forEach((item) => {
      if (item.getBoundingClientRect().top < window.innerHeight) {
        item.classList.add("is-visible");
      } else {
        revealObserver.observe(item);
      }
    });
  } else {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  }

  const accordionTriggers = document.querySelectorAll(".accordion-trigger");
  accordionTriggers.forEach((trigger) => {
    trigger.addEventListener("click", () => {
      const item = trigger.closest(".accordion-item");
      const panel = item?.querySelector(".accordion-panel");
      const isOpen = trigger.getAttribute("aria-expanded") === "true";

      accordionTriggers.forEach((otherTrigger) => {
        const otherItem = otherTrigger.closest(".accordion-item");
        const otherPanel = otherItem?.querySelector(".accordion-panel");
        otherTrigger.setAttribute("aria-expanded", "false");
        otherItem?.classList.remove("is-open");
        if (otherPanel) otherPanel.hidden = true;
      });

      if (!isOpen) {
        trigger.setAttribute("aria-expanded", "true");
        item?.classList.add("is-open");
        if (panel) panel.hidden = false;
      }
    });
  });

  const searchInput = document.querySelector("#agency-search");
  const agencyCards = [...document.querySelectorAll(".agency-card")];
  const filterButtons = [...document.querySelectorAll(".filter-pill")];
  const emptyState = document.querySelector("#agency-empty");
  let activeFilter = "all";

  const applyAgencyFilters = () => {
    const query = (searchInput?.value || "").trim().toLowerCase();
    let visibleCount = 0;

    agencyCards.forEach((card) => {
      const categories = (card.dataset.category || "").split(" ");
      const haystack = `${card.dataset.search || ""} ${card.textContent || ""}`.toLowerCase();
      const matchesFilter = activeFilter === "all" || categories.includes(activeFilter);
      const matchesQuery = !query || haystack.includes(query);
      const visible = matchesFilter && matchesQuery;
      card.hidden = !visible;
      if (visible) visibleCount += 1;
    });

    if (emptyState) emptyState.hidden = visibleCount !== 0;
  };

  searchInput?.addEventListener("input", applyAgencyFilters);
  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      activeFilter = button.dataset.filter || "all";
      filterButtons.forEach((item) => item.classList.toggle("is-active", item === button));
      applyAgencyFilters();
    });
  });

  let toastTimer;
  const showToast = (message) => {
    if (!toast || !toastText) return;
    toastText.textContent = message;
    toast.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove("is-visible"), 3200);
  };

  document.querySelectorAll("[data-placeholder]").forEach((button) => {
    button.addEventListener("click", () => {
      showToast(`${button.dataset.placeholder} link is ready to be connected to the official destination.`);
    });
  });

  const sections = [...document.querySelectorAll("main section[id]")];
  const navLinks = [...document.querySelectorAll('.primary-nav a[href^="#"]')];
  if ("IntersectionObserver" in window) {
    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        navLinks.forEach((link) => {
          const target = link.getAttribute("href")?.slice(1);
          link.classList.toggle("is-active", target === entry.target.id);
        });
      });
    }, { rootMargin: "-35% 0px -55%", threshold: 0 });
    sections.forEach((section) => sectionObserver.observe(section));
  }

  const currentYear = document.querySelector("#current-year");
  if (currentYear) currentYear.textContent = new Date().getFullYear();
})();

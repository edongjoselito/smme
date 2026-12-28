(() => {
  "use strict";

  // Changes in one form at a time are watched, so they are not lost by accident.
  let watched = null;
  const stateOf = (form) => new URLSearchParams(new FormData(form)).toString();
  const watch = (form) => { watched = form ? { form, start: stateOf(form) } : null; };
  const hasChanges = () => watched !== null && stateOf(watched.form) !== watched.start;
  watch(document.querySelector("form[data-guard]"));
  window.addEventListener("beforeunload", (event) => { if (hasChanges()) event.preventDefault(); });

  // A press that starts and ends on the dark area around a dialog.
  const onOutsidePress = (dialog, action) => {
    let pressed = null;
    dialog.addEventListener("pointerdown", (event) => { pressed = event.target; });
    dialog.addEventListener("click", (event) => { if (event.target === dialog && pressed === dialog) action(); });
  };

  // Ask a yes-or-no question. Only the dialog's own "yes" button answers true.
  const ask = document.querySelector("#confirm");
  const confirmed = ({ title, name = "", note = "", yes, no = "Cancel" }) => new Promise((resolve) => {
    const fill = (id, text) => {
      const part = ask.querySelector(id);
      part.textContent = text;
      part.hidden = text === "";
    };
    fill("#confirm-title", title);
    fill("#confirm-text", name);
    fill("#confirm-note", note);
    fill("#confirm-yes", yes);
    fill("#confirm-no", no);
    ask.returnValue = "";
    ask.addEventListener("close", () => resolve(ask.returnValue === "yes"), { once: true });
    ask.showModal();
    ask.querySelector(".modal__panel").focus();
  });
  if (ask) {
    ask.querySelector("#confirm-yes").addEventListener("click", () => ask.close("yes"));
    ask.querySelector("#confirm-no").addEventListener("click", () => ask.close());
    onOutsidePress(ask, () => ask.close());
  }

  // Every form: ask first where needed, then block a second send.
  let approved = null;
  document.addEventListener("submit", async (event) => {
    const form = event.target;
    if (form.dataset.confirm && form !== approved && ask?.showModal) {
      event.preventDefault();
      const { confirm: title, confirmText: name, confirmNote: note, confirmYes: yes } = form.dataset;
      if (!(await confirmed({ title, name, note, yes }))) return;
      approved = form;
      form.requestSubmit();
      approved = null;
      return;
    }
    if (form.dataset.sent) { event.preventDefault(); return; }
    form.dataset.sent = "1";
    form.querySelector(".btn[type=submit]")?.setAttribute("aria-disabled", "true");
    watch(null);
  });
  // Coming back with the Back button restores the page as it was left.
  window.addEventListener("pageshow", () => {
    document.querySelectorAll("form[data-sent]").forEach((form) => {
      delete form.dataset.sent;
      form.querySelector(".btn[type=submit]")?.removeAttribute("aria-disabled");
    });
  });

  // A required box holding only spaces counts as empty, as it does on the server.
  document.addEventListener("input", ({ target }) => {
    if (!target.required || !target.closest("form[data-guard]")) return;
    target.setCustomValidity(target.value !== "" && target.value.trim() === "" ? "Please fill out this field." : "");
  });

  // Add and edit links open their page's form in a modal. If anything is off,
  // the browser opens that page instead.
  const modal = document.querySelector("#form-modal");
  const openForm = async (link) => {
    if (link.getAttribute("aria-busy") === "true") return;
    link.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(link.href, { redirect: "manual" });
      if (response.type === "opaqueredirect") { location.assign(modal.dataset.signedOut); return; }
      const page = new DOMParser().parseFromString(await response.text(), "text/html");
      const content = page.querySelector(".editform");
      if (!response.ok || !content) throw new Error("No form on that page");

      const body = modal.querySelector("#form-modal-body");
      body.replaceChildren(content);
      prepareEditor(body);
      watch(body.querySelector("form[data-guard]"));
      modal.showModal();
      // On touch screens the keyboard would cover half the form, so wait for a tap.
      const first = body.querySelector("input[type=text]");
      if (matchMedia("(pointer: coarse)").matches) modal.querySelector(".modal__panel").focus();
      else { first.focus(); first.setSelectionRange(first.value.length, first.value.length); }
    } catch {
      location.assign(link.href);
    } finally {
      link.removeAttribute("aria-busy");
    }
  };
  const closeForm = async () => {
    if (!modal.open || ask.open) return;
    if (hasChanges() && !(await confirmed({
      title: "Discard your changes?", note: "What you typed here has not been saved.", yes: "Discard changes", no: "Keep editing",
    }))) return;
    watch(null);
    modal.close();
  };
  if (modal?.showModal) {
    document.addEventListener("click", (event) => {
      const link = event.target.closest("a[data-modal]");
      if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      openForm(link);
    });
    modal.addEventListener("click", (event) => {
      if (!event.target.closest("[data-close]")) return;
      event.preventDefault();
      closeForm();
    });
    onOutsidePress(modal, closeForm);
    modal.addEventListener("keydown", (event) => {
      if (event.key !== "Escape" || event.isComposing) return;
      event.preventDefault();
      closeForm();
    });
    // The Back gesture on phones.
    modal.addEventListener("cancel", (event) => { event.preventDefault(); closeForm(); });
  }

  // One group shows at a time; its tab, or a link to one of its questions, opens it.
  const search = document.querySelector("#faq-search");
  const groups = [...document.querySelectorAll(".group")];
  const tabs = [...document.querySelectorAll(".tabs a")];
  const addQuestion = document.querySelector("#add-question");
  let openGroup = groups[0];

  const setVisible = (group, on) => {
    group.hidden = !on;
    group.classList.toggle("is-open", on);
  };
  const showGroup = (group) => {
    openGroup = group;
    groups.forEach((other) => setVisible(other, other === group));
    tabs.forEach((tab) => {
      const on = tab.hash === `#${group.id}`;
      if (!on) { tab.removeAttribute("aria-current"); return; }
      tab.setAttribute("aria-current", "true");
      const bar = tab.parentElement;
      bar.scrollLeft = tab.offsetLeft - (bar.clientWidth - tab.offsetWidth) / 2;
    });
    const url = new URL(addQuestion.href);
    url.searchParams.set("group", group.id.replace("group-", ""));
    addQuestion.href = url;
  };
  // After hiding, moving or saving, the page comes back where it was left.
  const PLACE = "smme-admin-place";
  const sheetScrolls = () => getComputedStyle(document.querySelector(".sheet")).overflowY === "auto";
  const scroller = () => (sheetScrolls() ? document.querySelector(".sheet") : document.scrollingElement);
  // The notice on top pushes the list down, so it is left out of the stored place.
  const noticeHeight = () => {
    const notice = document.querySelector(".sheet .message");
    return notice ? notice.offsetHeight + parseFloat(getComputedStyle(notice).marginBottom) : 0;
  };
  const returnToPlace = () => {
    const place = JSON.parse(sessionStorage.getItem(PLACE) ?? "null");
    if (place?.path === location.pathname && location.hash) {
      scroller().scrollTo({ top: place.top > 0 ? place.top + noticeHeight() : 0, behavior: "instant" });
    }
  };
  const openFromAddress = (behavior = "auto") => {
    const target = document.getElementById(location.hash.slice(1));
    const group = target?.closest(".group");
    showGroup(group ?? openGroup);
    if (group && target !== group) target.scrollIntoView({ block: "nearest", behavior });
  };
  if (openGroup) {
    const settle = () => {
      openFromAddress("instant");
      returnToPlace();
      openFromAddress("instant");
    };
    settle();
    // Right after loading, the browser also jumps to the question in the address. Undo that.
    window.addEventListener("load", () => requestAnimationFrame(() => requestAnimationFrame(() => {
      settle();
      document.documentElement.classList.add("is-settled");
    })), { once: true });
    window.addEventListener("hashchange", () => openFromAddress());
    window.addEventListener("pagehide", () => {
      sessionStorage.setItem(PLACE, JSON.stringify({ path: location.pathname, top: scroller().scrollTop - noticeHeight() }));
    });
    tabs.forEach((tab) => {
      tab.addEventListener("click", (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey) return;
        event.preventDefault();
        history.replaceState(null, "", tab.hash);
        const show = () => showGroup(document.querySelector(tab.hash));
        if (!document.startViewTransition) { show(); return; }
        // A quick second click cuts the first fade short, which is fine.
        document.startViewTransition(show).ready.catch(() => {});
      });
    });
  }

  // Search every group while typing; clearing it goes back to the open tab.
  search?.addEventListener("input", () => {
    const query = search.value.trim().toLowerCase();
    let matches = 0;
    document.body.classList.toggle("is-searching", query !== "");
    groups.forEach((group) => {
      let shown = 0;
      group.querySelectorAll(".row").forEach((row) => {
        row.hidden = query !== "" && !row.querySelector(".row__body").textContent.toLowerCase().includes(query);
        if (!row.hidden) shown += 1;
      });
      setVisible(group, query === "" ? group === openGroup : shown > 0);
      matches += shown;
    });
    document.querySelector("#no-match").hidden = query === "" || matches > 0;
  });

  // The eye shows the password that was typed. It is hidden again before sending.
  document.querySelectorAll("[data-reveal]").forEach((eye) => {
    const input = document.getElementById(eye.dataset.reveal);
    const reveal = (on) => {
      input.type = on ? "text" : "password";
      eye.setAttribute("aria-pressed", String(on));
      eye.title = on ? "Hide password" : "Show password";
    };
    eye.hidden = false;
    // Keep the cursor, and a phone's keyboard, in the password box.
    eye.addEventListener("mousedown", (event) => event.preventDefault());
    eye.addEventListener("click", () => reveal(input.type === "password"));
    input.form.addEventListener("submit", () => reveal(false));
  });

  // The sheet scrolls, not the page, so send the scrolling keys to it.
  const sheet = document.querySelector(".sheet");
  document.addEventListener("keydown", (event) => {
    if (!sheet || document.activeElement !== document.body || event.metaKey || event.ctrlKey || event.altKey) return;
    if (["PageDown", "PageUp", "Home", "End", "ArrowDown", "ArrowUp", " "].includes(event.key)) sheet.focus({ preventScroll: true });
  });

  // Formatting buttons for the answer box.
  function prepareEditor(root) {
    const answer = root.querySelector("#answer");
    const tools = root.querySelector(".editor__tools");
    if (!answer || !tools) return;
    tools.hidden = false;

    // Replace the selection, then select part of what was inserted.
    const replace = (text, from, to) => {
      const start = answer.selectionStart;
      answer.setRangeText(text, start, answer.selectionEnd, "end");
      answer.focus();
      answer.setSelectionRange(start + from, start + to);
      answer.dispatchEvent(new Event("input", { bubbles: true }));
    };

    const formats = {
      bold: (picked) => { const t = picked || "bold text"; replace(`**${t}**`, 2, 2 + t.length); },
      italic: (picked) => { const t = picked || "italic text"; replace(`*${t}*`, 1, 1 + t.length); },
      link: (picked) => {
        const t = picked || "link text";
        const url = "https://";
        replace(`[${t}](${url})`, t.length + 3, t.length + 3 + url.length);
      },
      list: (picked) => {
        const lead = answer.selectionStart === 0 || answer.value[answer.selectionStart - 1] === "\n" ? "" : "\n";
        const t = lead + (picked || "First item").split("\n").map((line) => `- ${line}`).join("\n");
        replace(t, t.length, t.length);
      },
    };

    tools.addEventListener("click", (event) => {
      const button = event.target.closest("[data-format]");
      if (button) formats[button.dataset.format](answer.value.slice(answer.selectionStart, answer.selectionEnd));
    });
  }
  prepareEditor(document);
})();

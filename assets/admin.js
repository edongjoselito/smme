(() => {
  "use strict";

  // Changes in one form at a time are watched, so they are not lost by accident.
  let watched = null;
  const stateOf = (form) => new URLSearchParams(new FormData(form)).toString();
  const watch = (form) => { watched = form ? { form, start: stateOf(form) } : null; };
  const hasChanges = () => watched !== null && stateOf(watched.form) !== watched.start;
  watch(document.querySelector("form[data-guard]"));
  window.addEventListener("beforeunload", (event) => { if (hasChanges()) event.preventDefault(); });

  // Notices drop in from the top (Sileo, built in build/sileo). The module loads
  // with the first one. If it cannot, the notice is written on the page instead.
  const shell = document.querySelector(".shell");
  const onPage = ({ type, text, action }) => {
    const box = document.createElement("p");
    box.className = `message message--${type === "error" ? "error" : "ok"}`;
    box.setAttribute("role", type === "error" ? "alert" : "status");
    box.append(text);
    if (action) {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "link";
      button.textContent = action.label;
      button.addEventListener("click", action.run);
      box.append(button);
    }
    const page = document.querySelector(".sheet__in, .gate__form");
    page.querySelector(":scope > .message")?.remove();
    page.prepend(box);
  };
  const notify = (notice) => import(document.body.dataset.notices).then((module) => module.show(notice)).catch(() => onPage(notice));
  document.querySelectorAll("[data-notice]").forEach((message) => {
    message.remove();
    notify({ type: message.dataset.notice, text: message.textContent.trim() });
  });

  // A press that starts and ends on the dark area around a dialog.
  const onOutsidePress = (dialog, action) => {
    let pressed = null;
    dialog.addEventListener("pointerdown", (event) => { pressed = event.target; });
    dialog.addEventListener("click", (event) => { if (event.target === dialog && pressed === dialog) action(); });
  };

  // Ask a yes-or-no question. Only the dialog's own "yes" button answers true.
  const ask = document.querySelector("#confirm");
  const confirmed = ({ title, name = "", note = "", yes, no = "Cancel", icon = "trash-2" }) => new Promise((resolve) => {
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
    ask.querySelector(".modal__icon use").setAttribute("href", `#i-${icon}`);
    ask.classList.toggle("modal--calm", icon !== "trash-2"); // red is for what is lost for good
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
      const { confirm: title, confirmText: name, confirmNote, confirmYes: yes, confirmIcon: icon } = form.dataset;
      const note = icon === "log-out" && hasChanges() ? "What you typed on this page has not been saved." : confirmNote;
      if (!(await confirmed({ title, name, note, yes, icon }))) return;
      approved = form;
      form.requestSubmit();
      approved = null;
      return;
    }
    if (form.dataset.sent) { event.preventDefault(); return; }
    form.dataset.sent = "1";
    const button = event.submitter?.matches(".btn") ? event.submitter : form.querySelector(".btn[type=submit]");
    button?.setAttribute("aria-disabled", "true"); // also shows the spinner
    watch(null);
  });
  // Coming back with the Back button restores the page as it was left.
  window.addEventListener("pageshow", () => {
    document.querySelectorAll("form[data-sent]").forEach((form) => {
      delete form.dataset.sent;
      form.querySelectorAll(".btn[aria-disabled]").forEach((button) => button.removeAttribute("aria-disabled"));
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
      if (response.type === "opaqueredirect") { location.assign(shell.dataset.signedOut); return; }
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

  // The places to choose from belong to the chosen group.
  document.addEventListener("change", async ({ target }) => {
    const position = target.id === "group_id" ? target.form.querySelector("#position") : null;
    if (!position) return;
    const group = target.value;
    position.replaceChildren(new Option("Last", ""));
    try {
      const response = await fetch(`${target.form.action}?${new URLSearchParams({ group })}`, { redirect: "manual" });
      const page = new DOMParser().parseFromString(await response.text(), "text/html");
      if (response.ok && target.value === group) position.replaceChildren(...page.querySelector("#position").children);
    } catch {
      // "Last" is still right for any group.
    }
  });

  // Crop a chosen photo here, so it shows at once and even a large one sends
  // quickly. A photo the browser cannot open goes as it is, for the server to judge.
  document.querySelector("#photo")?.addEventListener("change", async ({ target }) => {
    const [file] = target.files;
    if (!file) return;
    try {
      const picture = await createImageBitmap(file);
      const side = Math.min(picture.width, picture.height);
      const canvas = document.createElement("canvas");
      canvas.className = "avatar";
      canvas.width = canvas.height = 512;
      const pen = canvas.getContext("2d");
      pen.fillStyle = "#fff";
      pen.fillRect(0, 0, 512, 512);
      pen.drawImage(picture, (picture.width - side) / 2, (picture.height - side) / 2, side, side, 0, 0, 512, 512);
      const cropped = await new Promise((resolve) => canvas.toBlob(resolve, "image/jpeg", 0.92));
      const files = new DataTransfer();
      files.items.add(new File([cropped], "photo.jpg", { type: "image/jpeg" }));
      if (target.files[0] !== file) return;
      target.files = files.files;
      document.querySelector(".photo__preview").replaceChildren(canvas);
      document.querySelector("#photo-help").textContent = "Press “Save profile” to keep this photo.";
    } catch {
      document.querySelector("#photo-help").textContent = `Chosen: ${file.name}. Press “Save profile” to send it.`;
    }
  });

  // After hiding, moving or saving, the page comes back where it was left.
  const PLACE = "smme-admin-place";
  const sheet = document.querySelector(".sheet");
  const sheetScrolls = () => getComputedStyle(sheet).overflowY === "auto";
  const scroller = () => (sheetScrolls() ? sheet : document.scrollingElement);
  if (document.querySelector("#faq-panel")) {
    const settle = () => {
      if (!location.hash) return;
      const place = JSON.parse(sessionStorage.getItem(PLACE) ?? "null");
      if (place?.path === location.pathname) {
        scroller().scrollTo({ top: place.top, behavior: "instant" });
      }
      document.getElementById(location.hash.slice(1))?.scrollIntoView({ block: "nearest", behavior: "instant" });
    };
    settle();
    // Right after loading, the browser also jumps to the question in the address. Undo that.
    window.addEventListener("load", () => requestAnimationFrame(() => requestAnimationFrame(() => {
      settle();
      document.documentElement.classList.add("is-settled");
    })), { once: true });
    window.addEventListener("pagehide", () => {
      sessionStorage.setItem(PLACE, JSON.stringify({ path: location.pathname, top: scroller().scrollTop }));
    });

    // On small screens the groups are a row of tabs that can run off the side.
    const tab = document.querySelector(".tabs [aria-current]");
    if (tab) tab.parentElement.scrollLeft = tab.offsetLeft - (tab.parentElement.clientWidth - tab.offsetWidth) / 2;
  }

  // Change the order of a group's questions: drag one, type its new number, or
  // press an arrow. The list changes at once and is saved behind it.
  const list = document.querySelector("#faq-list");
  if (list) {
    const calm = matchMedia("(prefers-reduced-motion: reduce)");
    const rows = () => [...list.children];
    const NUMBER = "[name=to]:not(button)";
    const numberBox = (row) => row.querySelector(NUMBER);

    const renumber = () => rows().forEach((row, i, { length }) => {
      numberBox(row).value = i + 1;
      const [up, down] = row.querySelectorAll(".move button");
      // A button that is about to switch off passes the focus to its partner.
      if (i === 0 && document.activeElement === up) { down.disabled = false; down.focus(); }
      if (i === length - 1 && document.activeElement === down) { up.disabled = false; up.focus(); }
      up.disabled = i === 0;
      down.disabled = i === length - 1;
    });

    // Saved one after another, because each number counts on the moves before it.
    let queue = Promise.resolve();
    let unsent = 0;
    const save = (row) => {
      renumber();
      const { action } = row.querySelector(".place");
      const body = new FormData(row.querySelector(".place"));
      const number = body.get("to");
      unsent += 1;
      queue = queue.then(async () => {
        const response = await fetch(action, {
          method: "POST", body, redirect: "manual", keepalive: true, headers: { "X-Requested-With": "XMLHttpRequest" },
        });
        if (response.type === "opaqueredirect") { unsent = 0; location.assign(shell.dataset.signedOut); return; }
        if (!response.ok) throw new Error(`Not saved: ${response.status}`);
        unsent -= 1;
        notify({ type: "success", id: "order", text: `Moved to number ${number}.` });
      });
      queue.catch(() => {
        unsent = 0;
        list.inert = true;
        notify({
          type: "error", id: "order", text: "The new order was not saved. Reload to see the order visitors see, then try again.",
          action: { label: "Reload", run: () => location.reload() },
        });
      });
    };
    window.addEventListener("beforeunload", (event) => { if (unsent > 0) event.preventDefault(); });

    // Make a change to the list and let the other rows slide to their new places.
    const slide = (change, except = null) => {
      const before = new Map(rows().map((row) => [row, row.offsetTop]));
      change();
      if (calm.matches) return;
      before.forEach((top, row) => {
        const gap = top - row.offsetTop;
        if (gap === 0 || row === except) return;
        row.animate([{ translate: `0 ${gap}px` }, { translate: "0 0" }], { duration: 200, easing: "cubic-bezier(.22, 1, .36, 1)" });
      });
    };

    const moveTo = (row, index) => {
      const all = rows();
      const from = all.indexOf(row);
      const to = Math.max(0, Math.min(index, all.length - 1));
      if (to === from) { renumber(); return; }
      const focused = row.contains(document.activeElement) ? document.activeElement : null;
      slide(() => {
        if (to > from) all[to].after(row);
        else all[to].before(row);
        focused?.focus({ preventScroll: true });
        // Before the rows start sliding, while the row counts as being in its new place.
        row.scrollIntoView({ block: "nearest" });
      });
      save(row);
    };

    const useTypedNumber = (box) => {
      const row = box.closest(".row");
      if (/^[1-9]\d*$/.test(box.value.trim())) moveTo(row, Number(box.value) - 1);
      else renumber();
    };
    list.addEventListener("focusin", ({ target }) => { if (target.matches(NUMBER)) target.select(); });
    list.addEventListener("change", ({ target }) => { if (target.matches(NUMBER)) useTypedNumber(target); });
    list.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && event.target.matches(NUMBER)) { renumber(); event.target.select(); }
    });
    list.addEventListener("submit", (event) => {
      const form = event.target;
      if (!form.matches(".place, .move")) return;
      event.preventDefault();
      event.stopPropagation();
      const row = form.closest(".row");
      if (form.matches(".place")) useTypedNumber(numberBox(row));
      else moveTo(row, rows().indexOf(row) + (event.submitter.value === "up" ? -1 : 1));
    });

    let sorting = false;
    const ignoreClick = () => {
      const swallow = (click) => { click.preventDefault(); click.stopPropagation(); };
      window.addEventListener("click", swallow, { capture: true, once: true });
      setTimeout(() => window.removeEventListener("click", swallow, true), 50);
    };
    const drag = (row, press, now = press.clientY) => {
      if (document.activeElement.matches(NUMBER)) document.activeElement.blur();
      const from = rows().indexOf(row);
      const grab = press.clientY - row.getBoundingClientRect().top;
      let pointer = now;
      let frame = 0;

      // Near the top or bottom edge the page scrolls along, faster the closer it gets.
      const scrollAlong = () => {
        const EDGE = 80;
        const area = sheetScrolls() ? sheet.getBoundingClientRect() : { top: 0, bottom: document.querySelector(".side").getBoundingClientRect().top };
        const past = pointer < area.top + EDGE ? pointer - area.top - EDGE : Math.max(0, pointer - area.bottom + EDGE);
        if (past !== 0) scroller().scrollBy({ top: Math.max(-18, Math.min(past / 4, 18)), behavior: "instant" });
      };
      const follow = () => {
        scrollAlong();
        const room = list.offsetHeight - row.offsetHeight;
        const top = Math.max(0, Math.min(pointer - grab - list.getBoundingClientRect().top, room));
        // Its neighbours step aside, so the dragged row itself never leaves the page.
        for (let next = row.nextElementSibling; next && top > row.offsetTop + next.offsetHeight / 2; next = row.nextElementSibling) {
          slide(() => row.before(next), row);
          renumber();
        }
        for (let back = row.previousElementSibling; back && top < back.offsetTop + back.offsetHeight / 2; back = row.previousElementSibling) {
          slide(() => row.after(back), row);
          renumber();
        }
        row.style.translate = `0 ${top - row.offsetTop}px`;
        frame = requestAnimationFrame(follow);
      };
      const track = (move) => { pointer = move.clientY; };
      const stop = (keep) => {
        cancelAnimationFrame(frame);
        window.removeEventListener("pointermove", track);
        window.removeEventListener("pointerup", drop);
        window.removeEventListener("pointercancel", cancel);
        sorting = false;
        document.removeEventListener("keydown", escape, true);
        const start = row.style.translate;
        row.style.translate = "";
        list.classList.remove("is-sorting");
        row.classList.remove("is-dragged");
        if (!keep) {
          const others = rows().filter((other) => other !== row);
          slide(() => (others[from] ? others[from].before(row) : list.append(row)));
          renumber();
          return;
        }
        if (!calm.matches) row.animate([{ translate: start }, { translate: "0 0" }], { duration: 160, easing: "ease-out" });
        if (rows().indexOf(row) !== from) save(row);
      };
      const drop = () => { ignoreClick(); stop(true); };
      const cancel = () => stop(false);
      const escape = (key) => {
        if (key.key !== "Escape") return;
        key.preventDefault();
        window.addEventListener("pointerup", ignoreClick, { once: true });
        stop(false);
      };

      sorting = true;
      row.setPointerCapture(press.pointerId);
      window.addEventListener("pointermove", track);
      window.addEventListener("pointerup", drop);
      window.addEventListener("pointercancel", cancel);
      document.addEventListener("keydown", escape, true);
      list.classList.add("is-sorting");
      row.classList.add("is-dragged");
      follow();
    };

    // The dots start a drag at once. Anywhere else on the row, a mouse has to move
    // first, so a click still opens the answer, and a finger has to rest for a
    // moment, so a swipe still scrolls.
    list.addEventListener("pointerdown", (press) => {
      const row = press.target.closest(".row");
      if (!row || sorting || press.button !== 0 || !press.isPrimary || press.target.closest("a, button, input, .answer")) return;
      if (press.target.closest(".grip")) { press.preventDefault(); drag(row, press); return; }

      const mouse = press.pointerType === "mouse";
      let rest = 0;
      const wait = new AbortController();
      const giveUp = () => { clearTimeout(rest); wait.abort(); };
      if (!mouse) rest = setTimeout(() => { giveUp(); drag(row, press); }, 280);
      window.addEventListener("pointermove", (move) => {
        if (Math.hypot(move.clientX - press.clientX, move.clientY - press.clientY) < 6) return;
        giveUp();
        if (mouse) drag(row, press, move.clientY);
      }, { signal: wait.signal });
      ["pointerup", "pointercancel"].forEach((end) => window.addEventListener(end, giveUp, { signal: wait.signal }));
    });
    // While a finger drags a row, the page must not scroll or open a menu.
    list.addEventListener("touchmove", (event) => { if (sorting) event.preventDefault(); }, { passive: false });
    list.addEventListener("contextmenu", (event) => { if (sorting) event.preventDefault(); });
  }

  // Search every group while typing. The results take the place of the open
  // group; clearing the box brings it back.
  const search = document.querySelector("#faq-search");
  if (search) {
    const home = document.querySelector("#faq-panel");
    let shown = home;
    let wait = 0;
    let request = null;
    const show = (panel) => { shown.replaceWith(panel); shown = panel; };
    search.addEventListener("input", () => {
      clearTimeout(wait);
      request?.abort();
      const query = search.value.trim();
      if (query === "") { show(home); return; }
      wait = setTimeout(async () => {
        request = new AbortController();
        const { signal } = request;
        try {
          const response = await fetch(`${search.form.action}?${new URLSearchParams({ q: query })}`, { redirect: "manual", signal });
          if (response.type === "opaqueredirect") { location.assign(shell.dataset.signedOut); return; }
          const page = new DOMParser().parseFromString(await response.text(), "text/html");
          const panel = page.querySelector("#faq-panel");
          if (!response.ok || !panel) throw new Error("No results on that page");
          if (!signal.aborted) show(panel);
        } catch {
          // Let the browser open the results page, or say what is wrong with it.
          if (!signal.aborted) search.form.requestSubmit();
        }
      }, 200);
    });
  }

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
